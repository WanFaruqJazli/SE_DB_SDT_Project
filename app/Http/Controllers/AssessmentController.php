<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Question;
use App\Models\ChildProfile;
use App\Models\ParentProfile;
use App\Models\ScreeningAssessment;
use App\Models\ReferralRecommendation;
use App\Services\NotificationDispatcher;

class AssessmentController extends Controller
{
    /**
     * Resolve the authenticated parent's identifier(s) for filtering ChildProfile records.
     */
    private function getAuthenticatedParentContext(): array
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized access. Please log in to continue.');
        }

        $username = $user->username ?? null;
        $userId = $user->user_id ?? $user->id ?? $username;
        $parentId = null;

        if (Schema::hasTable('parents')) {
            $query = DB::table('parents');
            if ($username && Schema::hasColumn('parents', 'username')) {
                $query->where('username', $username);
            } elseif (Schema::hasColumn('parents', 'user_id')) {
                $query->where('user_id', $userId);
            }
            $parent = $query->first();
            $parentId = $parent?->parent_id ?? $parent?->id;
        } elseif (Schema::hasTable('parent_profiles')) {
            $parent = ParentProfile::where('user_id', $userId)->first();
            $parentId = $parent?->parent_id ?? $parent?->id;
        }

        return [
            'user_id' => $userId,
            'username' => $username,
            'parent_id' => $parentId,
        ];
    }

    /**
     * Base query for children belonging to the currently logged-in parent.
     */
    private function ownedChildrenQuery()
    {
        $ctx = $this->getAuthenticatedParentContext();
        $query = ChildProfile::query();

        if (Schema::hasColumn('child_profiles', 'parent_id') && $ctx['parent_id'] !== null) {
            $query->where('parent_id', $ctx['parent_id']);
        } elseif (Schema::hasColumn('child_profiles', 'user_id')) {
            $query->where('user_id', $ctx['user_id']);
        }

        return $query;
    }

    /**
     * Normalize child attributes regardless of teammate's exact column naming.
     */
    private function normalizeChild($child)
    {
        $cid = $child->child_id ?? $child->id;
        $child->id_val = $cid;
        $child->full_name = $child->c_name
            ?? $child->full_name
            ?? $child->child_name
            ?? $child->name
            ?? trim(($child->first_name ?? '') . ' ' . ($child->last_name ?? ''))
            ?: ('Child #' . $cid);

        $dob = $child->date_of_birth ?? $child->dob ?? $child->birth_date ?? null;
        $child->age_months = $child->age_months
            ?? $child->age
            ?? ($dob ? (int) Carbon::parse($dob)->diffInMonths(now()) : null);

        return $child;
    }

    /**
     * Find a specific child and verify ownership by the authenticated parent.
     */
    private function findOwnedChild($child_id)
    {
        $pk = Schema::hasColumn('child_profiles', 'child_id') ? 'child_id' : 'id';
        $child = $this->ownedChildrenQuery()->where($pk, $child_id)->firstOrFail();

        return $this->normalizeChild($child);
    }

    /**
     * 6.2.2.1 Child Selection Screen
     */
    public function selectChild()
    {
        $ctx = $this->getAuthenticatedParentContext();
        $children = $this->ownedChildrenQuery()->get()->map(function ($child) use ($ctx) {
            $child = $this->normalizeChild($child);
            $cid = $child->id_val;
            $draftKey = "mchat_draft_{$ctx['user_id']}_{$cid}";

            $child->has_draft = session()->has($draftKey);
            $child->draft_count = count(session($draftKey, []));

            $latest = ScreeningAssessment::where('child_id', $cid)
                ->orderByDesc(Schema::hasColumn('screening_assessments', 'assessment_id') ? 'assessment_id' : 'id')
                ->first();

            $child->last_risk = $latest?->risk_level;
            $child->last_date = $latest?->date_completed
                ?? $latest?->assessment_date
                ?? $latest?->created_at?->format('Y-m-d');

            return $child;
        });

        return view('screening.select_child', compact('children'));
    }

    /**
     * 6.2.2.2 - 6.2.2.4 M-CHAT-R 20-Item Questionnaire
     */
    public function create($child_id)
    {
        $ctx = $this->getAuthenticatedParentContext();
        $child = $this->findOwnedChild($child_id);
        $questions = Question::orderBy('question_order')->get();
        $draftKey = "mchat_draft_{$ctx['user_id']}_{$child->id_val}";
        $savedAnswers = session($draftKey, []);

        return view('screening.create', compact('child', 'questions', 'savedAnswers'));
    }

    /**
     * 6.2.2.4 Save Progress Draft (AJAX or Form Post)
     */
    public function saveDraft(Request $request, $child_id)
    {
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'in:yes,no'],
        ]);

        $ctx = $this->getAuthenticatedParentContext();
        $child = $this->findOwnedChild($child_id);
        $answers = $validated['answers'] ?? [];
        $draftKey = "mchat_draft_{$ctx['user_id']}_{$child->id_val}";

        session([$draftKey => $answers]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'saved',
                'count' => count($answers),
            ]);
        }

        return redirect()
            ->route('screening.create', $child->id_val)
            ->with('draft_saved_modal', true);
    }

    /**
     * 6.2.2.3 Validation + Score Calculation + Store Assessment
     */
    public function store(Request $request, $child_id)
    {
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'in:yes,no'],
        ]);

        $ctx = $this->getAuthenticatedParentContext();
        $child = $this->findOwnedChild($child_id);
        $questions = Question::orderBy('question_order')->get();
        $answers = $validated['answers'] ?? [];
        $draftKey = "mchat_draft_{$ctx['user_id']}_{$child->id_val}";
        $missing = [];

        foreach ($questions as $q) {
            $qid = $q->question_id;
            if (!isset($answers[$qid]) || !in_array($answers[$qid], ['yes', 'no'], true)) {
                $missing[] = $q->question_order;
            }
        }

        // 6.2.2.3 Missing Answer Validation Alert
        if (!empty($missing)) {
            session([$draftKey => $answers]);
            return redirect()
                ->route('screening.create', $child->id_val)
                ->withInput()
                ->with('missing_questions', $missing);
        }

        // Calculate M-CHAT-R Score (1 point when answer != expected_answer)
        $score = 0;
        foreach ($questions as $q) {
            $qid = $q->question_id;
            $userAns = strtolower($answers[$qid]);
            $expected = strtolower($q->expected_answer);
            if ($userAns !== $expected) {
                $score++;
            }
        }

        // Risk Classification (0-2 Low, 3-7 Medium, 8-20 High)
        if ($score <= 2) {
            $riskLevel = 'Low Risk';
            $recommendationText = 'Your child scored in the Low Risk range (0–2). No immediate clinical follow-up is required unless developmental concerns arise. Continue routine developmental monitoring and rescreen at 24 months if your child is currently younger.';
        } elseif ($score <= 7) {
            $riskLevel = 'Medium Risk';
            $recommendationText = 'Your child scored in the Medium Risk range (3–7). We recommend scheduling an M-CHAT-R Follow-Up interview with your pediatrician or primary healthcare provider to clarify specific responses and determine whether further developmental evaluation is needed.';
        } else {
            $riskLevel = 'High Risk';
            $recommendationText = 'Your child scored in the High Risk range (8–20). Please consult a pediatrician, developmental specialist, or early intervention program promptly for a comprehensive diagnostic evaluation. Early support makes a meaningful difference.';
        }

        // Clear saved draft after valid submission
        session()->forget($draftKey);

        // Save ScreeningAssessment record
        $assessment = new ScreeningAssessment();
        $assessment->child_id = $child->id_val;
        $assessment->total_score = $score;
        $assessment->risk_level = $riskLevel;

        if (Schema::hasColumn('screening_assessments', 'date_completed')) {
            $assessment->date_completed = now();
        }
        if (Schema::hasColumn('screening_assessments', 'assessment_date')) {
            $assessment->assessment_date = now()->toDateString();
        }
        if (Schema::hasColumn('screening_assessments', 'status')) {
            $assessment->status = 'Completed';
        }
        if (Schema::hasColumn('screening_assessments', 'assessment_status')) {
            $assessment->assessment_status = 'completed';
        }
        if (Schema::hasColumn('screening_assessments', 'responses')) {
            $assessment->responses = json_encode($answers);
        }

        $assessment->save();
        $assessmentId = $assessment->assessment_id ?? $assessment->id;

        // Save ReferralRecommendation record
        $rec = new ReferralRecommendation();
        $rec->assessment_id = $assessmentId;

        if (Schema::hasColumn('referral_recommendations', 'follow_up_action')) {
            $rec->follow_up_action = $recommendationText;
        }
        if (Schema::hasColumn('referral_recommendations', 'recommendation_text')) {
            $rec->recommendation_text = $recommendationText;
        }
        if (Schema::hasColumn('referral_recommendations', 'recommendation')) {
            $rec->recommendation = $recommendationText;
        }
        if (Schema::hasColumn('referral_recommendations', 'risk_category')) {
            $rec->risk_category = $riskLevel;
        }
        if (Schema::hasColumn('referral_recommendations', 'date_issued')) {
            $rec->date_issued = now()->toDateString();
        }
        if (Schema::hasColumn('referral_recommendations', 'status')) {
            $rec->status = 'Pending';
        }
        if (Schema::hasColumn('referral_recommendations', 'created_at')) {
            $rec->created_at = now();
        }

        $rec->save();

        // Dispatch Parent & NGO Admin Notifications (SD006 & SD007)
        NotificationDispatcher::dispatchForScreening(
            $request->user(),
            (int) $assessmentId,
            (string) $child->full_name,
            (int) $score,
            (string) $riskLevel
        );

        $isHighRisk = str_contains(strtolower($riskLevel), 'high');

        return redirect()
            ->route('screening.result', $assessmentId)
            ->with('toast_alert', [
                'type'    => $isHighRisk ? 'high' : 'info',
                'title'   => $isHighRisk ? 'High-Risk Screening Alert' : 'Screening Completed',
                'message' => $isHighRisk
                    ? "{$child->full_name} scored {$score}/20 (High Risk). A notification has been added to your inbox and sent to ESR NGO Admins."
                    : "{$child->full_name}'s screening result ({$riskLevel}) is ready and saved to your Notifications.",
            ]);
    }

    /**
     * 6.2.2.5 (Low), 6.2.2.6 (Medium), 6.2.2.7 (High) Result Screen
     */
    public function result($assessment_id)
    {
        $ownedChildIds = $this->ownedChildrenQuery()
            ->pluck(Schema::hasColumn('child_profiles', 'child_id') ? 'child_id' : 'id');

        $pk = Schema::hasColumn('screening_assessments', 'assessment_id') ? 'assessment_id' : 'id';
        $dbRecord = ScreeningAssessment::where($pk, $assessment_id)
            ->whereIn('child_id', $ownedChildIds)
            ->firstOrFail();

        $child = $this->findOwnedChild($dbRecord->child_id);
        $rec = ReferralRecommendation::where('assessment_id', $assessment_id)->first();

        $record = [
            'assessment_id' => $assessment_id,
            'child_id' => $child->id_val,
            'child_name' => $child->full_name,
            'age_months' => $child->age_months,
            'date' => $dbRecord->date_completed ?? $dbRecord->assessment_date ?? $dbRecord->created_at?->format('d M Y, h:i A'),
            'score' => $dbRecord->total_score,
            'risk_level' => $dbRecord->risk_level,
            'recommendation' => $rec?->follow_up_action
                ?? $rec?->recommendation_text
                ?? $rec?->recommendation
                ?? '',
        ];

        return view('screening.result', compact('record'));
    }

    /**
     * 6.2.2.8 Results & History Screen
     */
    public function history(Request $request)
    {
        $filterRisk = $request->query('risk', 'all');
        $ownedChildren = $this->ownedChildrenQuery()->get()->mapWithKeys(function ($c) {
            $c = $this->normalizeChild($c);
            return [$c->id_val => $c];
        });

        $pk = Schema::hasColumn('screening_assessments', 'assessment_id') ? 'assessment_id' : 'id';
        $query = ScreeningAssessment::whereIn('child_id', $ownedChildren->keys())
            ->orderByDesc($pk);

        if ($filterRisk !== 'all') {
            $query->where('risk_level', $filterRisk);
        }

        $records = $query->get()->map(function ($row) use ($ownedChildren, $pk) {
            $child = $ownedChildren->get($row->child_id);
            return [
                'assessment_id' => $row->{$pk},
                'child_id' => $row->child_id,
                'child_name' => $child?->full_name ?? ('Child #' . $row->child_id),
                'age_months' => $child?->age_months,
                'date' => $row->date_completed ?? $row->assessment_date ?? $row->created_at?->format('d M Y'),
                'score' => $row->total_score,
                'risk_level' => $row->risk_level,
            ];
        });

        return view('screening.history', compact('records', 'filterRisk'));
    }
}