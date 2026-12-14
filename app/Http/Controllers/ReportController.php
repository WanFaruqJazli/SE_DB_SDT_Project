<?php

namespace App\Http\Controllers;

use App\Models\NGOAdmin;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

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

        return view('reports.dashboard', compact('admin', 'stats', 'recent', 'referralCounts', 'start', 'end'));
    }

    public function highRisk(Request $request)
    {
        $admin = $this->currentAdmin();
        [$start, $end] = $this->dateRange($request);

        $rows = $this->reports->highRiskChildren($start, $end);

        return view('reports.high_risk', compact('admin', 'rows', 'start', 'end'));
    }

    public function highRiskPdf(Request $request)
    {
        $admin = $this->currentAdmin();
        [$start, $end] = $this->dateRange($request);

        $rows = $this->reports->highRiskChildren($start, $end);
        $generatedAt = now();
        $generatedBy = Auth::user()->u_name ?? Auth::user()->username;

        $pdf = Pdf::loadView('reports.pdf.high_risk', compact('rows', 'start', 'end', 'generatedAt', 'generatedBy', 'admin'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('high-risk-children-report-'.$generatedAt->format('Ymd-His').'.pdf');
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
