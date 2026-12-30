<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitAssessmentRequest;
use App\Models\ChildProfile;
use App\Models\Question;
use App\Models\ScreeningAssessment;
use App\Services\ScreeningAssessmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    public function __construct(
        private ScreeningAssessmentService $assessmentService
    ) {}

    private function ownedChildrenQuery()
    {
        $parentId = DB::table('parents')
            ->where('username', Auth::user()->username)
            ->value('parent_id');

        return ChildProfile::where('parent_id', $parentId);
    }

    private function draftKey(int $childId): string
    {
        return 'mchat_draft_' . Auth::user()->username . '_' . $childId;
    }

    public function selectChild()
    {
        $children = $this->ownedChildrenQuery()
            ->with(['assessments' => fn ($q) => $q->orderByDesc('assessment_id')])
            ->get()
            ->map(function (ChildProfile $child) {
                $draft = session($this->draftKey($child->child_id), []);
                $latest = $child->assessments->first();

                $child->id_val = $child->child_id;
                $child->full_name = $child->c_name;
                $child->has_draft = !empty($draft);
                $child->draft_count = count($draft);
                $child->last_risk = $latest?->risk_level;
                $child->last_date = $latest?->date_completed;

                return $child;
            });

        return view('screening.select_child', compact('children'));
    }

    public function create(ChildProfile $child)
    {
        $this->authorize('access', $child);

        $child->id_val = $child->child_id;
        $child->full_name = $child->c_name;

        $questions = Question::orderBy('question_order')->get();
        $savedAnswers = session($this->draftKey($child->child_id), []);

        return view('screening.create', compact('child', 'questions', 'savedAnswers'));
    }

    public function saveDraft(SubmitAssessmentRequest $request, ChildProfile $child)
    {
        $this->authorize('access', $child);

        $answers = $request->validated()['answers'] ?? [];
        session([$this->draftKey($child->child_id) => $answers]);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'saved', 'count' => count($answers)]);
        }

        return redirect()
            ->route('screening.create', $child->child_id)
            ->with('draft_saved_modal', true);
    }

    public function store(SubmitAssessmentRequest $request, ChildProfile $child)
    {
        $this->authorize('access', $child);

        $questions = Question::orderBy('question_order')->get();
        $answers = $request->validated()['answers'] ?? [];
        $missing = $this->assessmentService->findMissingQuestions($questions, $answers);

        if (!empty($missing)) {
            session([$this->draftKey($child->child_id) => $answers]);
            return redirect()
                ->route('screening.create', $child->child_id)
                ->withInput()
                ->with('missing_questions', $missing);
        }

        session()->forget($this->draftKey($child->child_id));

        $assessment = $this->assessmentService->submitAssessment(
            $request->user(),
            $child,
            $questions,
            $answers
        );

        $isHighRisk = $assessment->risk_level === 'High Risk';

        return redirect()
            ->route('screening.result', $assessment->assessment_id)
            ->with('toast_alert', [
                'type'    => $isHighRisk ? 'high' : 'info',
                'title'   => $isHighRisk ? 'High-Risk Screening Alert' : 'Screening Completed',
                'message' => $isHighRisk
                    ? "{$child->c_name} scored {$assessment->total_score}/20 (High Risk). A notification has been added to your inbox and sent to ESR NGO Admins."
                    : "{$child->c_name}'s screening result ({$assessment->risk_level}) is ready and saved to your Notifications.",
            ]);
    }

    public function result(ScreeningAssessment $assessment)
    {
        $assessment->load(['child', 'referralRecommendation']);
        $this->authorize('access', $assessment->child);

        $record = [
            'assessment_id'  => $assessment->assessment_id,
            'child_id'       => $assessment->child->child_id,
            'child_name'     => $assessment->child->c_name,
            'age_months'     => $assessment->child->age_months,
            'date'           => $assessment->date_completed,
            'score'          => $assessment->total_score,
            'risk_level'     => $assessment->risk_level,
            'recommendation' => $assessment->referralRecommendation?->follow_up_action ?? '',
        ];

        return view('screening.result', compact('record'));
    }

    public function history(Request $request)
    {
        $filterRisk = $request->query('risk', 'all');
        $ownedChildIds = $this->ownedChildrenQuery()->pluck('child_id');

        $query = ScreeningAssessment::with('child')
            ->whereIn('child_id', $ownedChildIds)
            ->orderByDesc('assessment_id');

        if ($filterRisk !== 'all') {
            $query->where('risk_level', $filterRisk);
        }

        $records = $query->get()->map(fn (ScreeningAssessment $row) => [
            'assessment_id' => $row->assessment_id,
            'child_id'      => $row->child_id,
            'child_name'    => $row->child->c_name,
            'age_months'    => $row->child->age_months,
            'date'          => $row->date_completed,
            'score'         => $row->total_score,
            'risk_level'    => $row->risk_level,
        ]);

        return view('screening.history', compact('records', 'filterRisk'));
    }
} 