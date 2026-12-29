<?php

namespace App\Http\Controllers;

use App\Models\ChildProfile;
use App\Models\NGOAdmin;
use App\Models\Report;
use App\Models\ScreeningAssessment;
use App\Services\GeneratedReportService;
use App\Services\ReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reports,
        private readonly GeneratedReportService $generatedReports,
    ) {}

    private function currentAdmin(): NGOAdmin
    {
        $admin = NGOAdmin::where('username', Auth::user()->username)->first();
        abort_unless($admin, 403, 'No NGO administrator profile is linked to this account.');

        return $admin;
    }

    private function dateRange(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'The end date must be the same as or after the start date.',
        ]);

        return [$validated['start_date'] ?? null, $validated['end_date'] ?? null];
    }

    public function dashboard(Request $request)
    {
        $admin = $this->currentAdmin();
        [$start, $end] = $this->dateRange($request);

        $stats = $this->reports->dashboardStatistics($start, $end);
        $recent = $this->reports->completedAssessmentsInRange($start, $end, 8);
        $referralCounts = $this->reports->referralStatusCounts();
        $generatedCount = Report::query()
            ->when($start, fn ($query) => $query->whereDate('generated_at', '>=', $start))
            ->when($end, fn ($query) => $query->whereDate('generated_at', '<=', $end))
            ->count();
        $downloadCount = DB::table('report_download_histories')
            ->when($start, fn ($query) => $query->whereDate('downloaded_at', '>=', $start))
            ->when($end, fn ($query) => $query->whereDate('downloaded_at', '<=', $end))
            ->count();

        return view('reports.dashboard', compact('admin', 'stats', 'recent', 'referralCounts', 'start', 'end', 'generatedCount', 'downloadCount'));
    }

    public function highRisk(Request $request)
    {
        $admin = $this->currentAdmin();
        [$start, $end] = $this->dateRange($request);

        $rows = $this->reports->highRiskChildren($start, $end);

        return view('reports.high_risk', compact('admin', 'rows', 'start', 'end'));
    }

    public function highRiskPdf(Request $request): Response
    {
        abort_if($request->isMethod('HEAD'), 405);
        $admin = $this->currentAdmin();
        [$start, $end] = $this->dateRange($request);
        $report = $this->generatedReports->generate($admin, 'high-risk-children', $start, $end);

        return $this->generatedReports->download($report, $request->user(), $request);
    }

    public function archive(Request $request): View
    {
        $admin = $this->currentAdmin();
        [$activityStart, $activityEnd] = $this->dateRange($request);
        $reports = Report::with('generator')->withCount('assessments')
            ->withMin('assessments as first_screening_date', 'date_completed')
            ->withMax('assessments as last_screening_date', 'date_completed')
            ->when($activityStart, fn ($query) => $query->whereDate('generated_at', '>=', $activityStart))
            ->when($activityEnd, fn ($query) => $query->whereDate('generated_at', '<=', $activityEnd))
            ->orderByDesc('report_id')->paginate(10, pageName: 'reports_page')->withQueryString();
        $childReportIds = $reports->getCollection()->where('report_scope', 'child')->pluck('report_id')->all();
        $childrenByReport = DB::table('report_assessments as links')
            ->join('screening_assessments as assessments', 'assessments.assessment_id', '=', 'links.assessment_id')
            ->join('child_profiles as children', 'children.child_id', '=', 'assessments.child_id')
            ->whereIntegerInRaw('links.report_id', $childReportIds)
            ->distinct()->orderBy('children.c_name')
            ->get(['links.report_id', 'children.child_id', 'children.c_name'])
            ->groupBy('report_id')->map(fn ($children) => $children->pluck('c_name')->join(', '));
        $downloads = DB::table('report_download_histories as downloads')
            ->join('reports', 'reports.report_id', '=', 'downloads.report_id')
            ->join('user_accounts as accounts', 'accounts.username', '=', 'downloads.username')
            ->when($activityStart, fn ($query) => $query->whereDate('downloads.downloaded_at', '>=', $activityStart))
            ->when($activityEnd, fn ($query) => $query->whereDate('downloads.downloaded_at', '<=', $activityEnd))
            ->orderByDesc('downloads.download_id')
            ->paginate(10, ['downloads.*', 'reports.report_name', 'accounts.u_name', 'accounts.u_role'], 'downloads_page')
            ->withQueryString();
        $types = Report::TYPES;
        $selection = $request->validate([
            'report_type' => ['nullable', Rule::in(array_keys($types))],
            'child_id' => ['nullable', 'integer', 'min:1'],
            'assessment_id' => ['nullable', 'integer', 'min:1'],
        ]);
        $childOptions = ChildProfile::whereHas('assessments', fn ($query) => $query->where('assessment_status', ReportService::STATUS_COMPLETED))
            ->orderBy('c_name')->orderBy('child_id')->get(['child_id', 'c_name'])
            ->mapWithKeys(fn (ChildProfile $child) => [$child->child_id => "{$child->c_name} (#{$child->child_id})"]);
        $assessmentOptions = ScreeningAssessment::with('child:child_id,c_name')->where('assessment_status', ReportService::STATUS_COMPLETED)
            ->orderByDesc('date_completed')->orderByDesc('assessment_id')->get(['assessment_id', 'child_id', 'date_completed'])
            ->mapWithKeys(fn (ScreeningAssessment $assessment) => [
                $assessment->assessment_id => "{$assessment->child->c_name} (#{$assessment->assessment_id}) · {$assessment->date_completed}",
            ]);

        return view('reports.archive', compact(
            'admin', 'types', 'reports', 'childrenByReport', 'downloads', 'activityStart', 'activityEnd',
            'selection', 'childOptions', 'assessmentOptions',
        ));
    }

    public function generate(Request $request): RedirectResponse
    {
        $admin = $this->currentAdmin();
        [$start, $end] = $this->dateRange($request);
        $selection = $request->validate([
            'report_type' => ['required', Rule::in(array_keys(Report::TYPES))],
            'child_id' => ['exclude_unless:report_type,child-screening-history', 'required', 'integer', 'min:1'],
            'assessment_id' => ['exclude_unless:report_type,mchat-assessment', 'required', 'integer', 'min:1'],
        ]);
        $report = $this->generatedReports->generate(
            $admin, $selection['report_type'], $start, $end,
            isset($selection['child_id']) ? (int) $selection['child_id'] : null,
            isset($selection['assessment_id']) ? (int) $selection['assessment_id'] : null,
        );

        return redirect()->route('reports.archive')->with('report_generated', $report->report_id);
    }

    public function download(Request $request, Report $report): Response
    {
        $this->currentAdmin();

        return $this->generatedReports->download($report, $request->user(), $request);
    }

    public function records(Request $request)
    {
        $admin = $this->currentAdmin();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'risk' => ['nullable', 'in:'.implode(',', ReportService::RISK_LEVELS)],
            'attention' => ['nullable', 'boolean'],
            'monitored' => ['nullable', 'in:mine'],
        ]);

        $children = $this->reports->childScreeningSummary([
            'search' => $filters['search'] ?? null,
            'risk' => $filters['risk'] ?? null,
            'attention' => (bool) ($filters['attention'] ?? false),
            'monitored_by' => ($filters['monitored'] ?? null) === 'mine' ? $admin->admin_id : null,
        ]);

        return view('reports.records', compact('admin', 'children', 'filters'));
    }

    public function childHistory(int $childId)
    {
        $admin = $this->currentAdmin();

        $child = $this->reports->childWithParent($childId);
        abort_unless($child, 404);

        $history = $this->reports->screeningHistory($childId);

        return view('reports.child_history', compact('admin', 'child', 'history'));
    }
}
