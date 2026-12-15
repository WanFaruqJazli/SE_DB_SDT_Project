<?php

namespace App\Services;

use App\Models\AssessmentAnswer;
use App\Models\ChildProfile;
use App\Models\Question;
use App\Models\ReferralRecommendation;
use App\Models\ScreeningAssessment;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ScreeningAssessmentService
{
    /**
     * Validate that all 20 M-CHAT-R questions are answered.
     * Returns an array of missing question_order numbers.
     */
    public function findMissingQuestions(Collection $questions, array $answers): array
    {
        $missing = [];
        foreach ($questions as $q) {
            $ans = $answers[$q->question_id] ?? null;
            if (!in_array($ans, ['yes', 'no'], true)) {
                $missing[] = $q->question_order;
            }
        }
        return $missing;
    }

    /**
     * Calculate M-CHAT-R score, persist assessment + answers + referral, and dispatch notifications.
     */
    public function submitAssessment(User $user, ChildProfile $child, Collection $questions, array $answers): ScreeningAssessment
    {
        $score = $this->calculateScore($questions, $answers);
        [$riskLevel, $recommendationText] = $this->classifyRisk($score);

        $assessment = DB::transaction(function () use ($child, $questions, $answers, $score, $riskLevel, $recommendationText) {
            $assessment = ScreeningAssessment::create([
                'child_id'          => $child->child_id,
                'date_completed'    => now()->toDateString(),
                'total_score'       => $score,
                'risk_level'        => $riskLevel,
                'assessment_status' => 'completed',
            ]);

            foreach ($questions as $q) {
                AssessmentAnswer::create([
                    'assessment_id' => $assessment->assessment_id,
                    'question_id'   => $q->question_id,
                    'parent_answer' => strtolower($answers[$q->question_id]),
                ]);
            }

            ReferralRecommendation::create([
                'assessment_id'    => $assessment->assessment_id,
                'risk_category'    => $riskLevel,
                'follow_up_action' => $recommendationText,
                'referral_status'  => 'pending',
                'date_issued'      => now()->toDateString(),
            ]);

            return $assessment;
        });

        NotificationDispatcher::dispatchForScreening(
            $user,
            (int) $assessment->assessment_id,
            (string) $child->c_name,
            (int) $score,
            (string) $riskLevel
        );

        return $assessment;
    }

    private function calculateScore(Collection $questions, array $answers): int
    {
        $score = 0;
        foreach ($questions as $q) {
            $userAns = strtolower($answers[$q->question_id]);
            $expected = strtolower($q->expected_answer);
            if ($userAns !== $expected) {
                $score++;
            }
        }
        return $score;
    }

    private function classifyRisk(int $score): array
    {
        return match (true) {
            $score <= 2 => [
                'Low Risk',
                'Your child scored in the Low Risk range (0–2). No immediate clinical follow-up is required unless developmental concerns arise. Continue routine developmental monitoring and rescreen at 24 months if your child is currently younger.',
            ],
            $score <= 7 => [
                'Medium Risk',
                'Your child scored in the Medium Risk range (3–7). We recommend scheduling an M-CHAT-R Follow-Up interview with your pediatrician or primary healthcare provider to clarify specific responses and determine whether further developmental evaluation is needed.',
            ],
            default => [
                'High Risk',
                'Your child scored in the High Risk range (8–20). Please consult a pediatrician, developmental specialist, or early intervention program promptly for a comprehensive diagnostic evaluation. Early support makes a meaningful difference.',
            ],
        };
    }
}