<?php

namespace App\Http\Controllers;

use App\Models\ChildProfile;
use App\Models\ReferralRecommendation;
use App\Models\ScreeningAssessment;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService)
    {
    }

    public function dashboard(Request $request)
    {
        $data = $this->reportService->getDashboardData(
            $request->query('period', 'all'),
            $request->query('from') ?? $request->query('start_date'),
            $request->query('to') ?? $request->query('end_date')
        );

        return view('reports.dashboard', $data);
    }

    public function records(Request $request)
    {
        $period = $request->query('period', 'all');
        $from = $request->query('from') ?? $request->query('start_date');
        $to = $request->query('to') ?? $request->query('end_date');

        [$startDate, $endDate] = $this->reportService->resolveDateRange($period, $from, $to);

        $records = $this->reportService->getScreeningRecords(
            $period,
            $from,
            $to,
            $request->query('risk_level')
        );

        return view('reports.records', [
            'records' => $records,
            'rows'    => $records,
            'start'   => $startDate?->toDateString(),
            'end'     => $endDate?->toDateString(),
        ]);
    }

    public function highRisk(Request $request)
    {
        $period = $request->query('period', 'all');
        $from = $request->query('from') ?? $request->query('start_date');
        $to = $request->query('to') ?? $request->query('end_date');

        [$startDate, $endDate] = $this->reportService->resolveDateRange($period, $from, $to);

        $cases = $this->reportService->getHighRiskCases($period, $from, $to);

        return view('reports.high_risk', [
            'rows'  => $cases,
            'cases' => $cases,
            'start' => $startDate?->toDateString(),
            'end'   => $endDate?->toDateString(),
        ]);
    }

    public function childHistory(ChildProfile $child)
    {
        $assessments = ScreeningAssessment::with(['answers.question', 'referralRecommendation'])
            ->where('child_id', $child->child_id)
            ->orderByDesc('date_completed')
            ->get();

        return view('reports.child_history', compact('child', 'assessments'));
    }

    public function exportHighRiskPdf(Request $request)
    {
        $period = $request->query('period', 'all');
        $from = $request->query('from') ?? $request->query('start_date');
        $to = $request->query('to') ?? $request->query('end_date');

        [$startDate, $endDate] = $this->reportService->resolveDateRange($period, $from, $to);

        $cases = $this->reportService->getHighRiskCases($period, $from, $to);

        $user = $request->user();
        $admin = (object) [
            'admin_id' => $user?->admin_id ?? $user?->user_id ?? $user?->id ?? '-',
        ];

        return view('reports.pdf.high_risk', [
            'rows'        => $cases,
            'cases'       => $cases,
            'period'      => $period,
            'from'        => $from,
            'to'          => $to,
            'start'       => $startDate?->toDateString(),
            'end'         => $endDate?->toDateString(),
            'generatedAt' => now(),
            'generatedBy' => $user?->u_name ?? $user?->name ?? 'Administrator',
            'admin'       => $admin,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $reportType = $request->query('type', 'all_screenings');
        $period = $request->query('period', 'all');
        $from = $request->query('from') ?? $request->query('start_date');
        $to = $request->query('to') ?? $request->query('end_date');

        [$startDate, $endDate] = $this->reportService->resolveDateRange($period, $from, $to);

        $fileName = "aware_{$reportType}_{$period}_" . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($reportType, $startDate, $endDate) {
            $handle = fopen('php://output', 'w');

            if ($reportType === 'referrals') {
                fputcsv($handle, [
                    'Referral ID', 'Child Name', 'Risk Category',
                    'Referral Status', 'Follow-Up Action', 'Date Issued',
                ]);

                $query = ReferralRecommendation::with(['assessment.child'])
                    ->when($startDate && $endDate, fn ($q) => $q->whereBetween('date_issued', [
                        $startDate->toDateString(),
                        $endDate->toDateString(),
                    ]));

                foreach ($query->orderByDesc('date_issued')->get() as $ref) {
                    $child = $ref->assessment?->child;
                    fputcsv($handle, [
                        $ref->recommendation_id,
                        $child?->c_name ?? '-',
                        $ref->risk_category,
                        $ref->referral_status,
                        $ref->follow_up_action,
                        $ref->date_issued,
                    ]);
                }
            } else {
                fputcsv($handle, [
                    'Assessment ID', 'Child Name', 'Gender',
                    'Total Score', 'Risk Level', 'Status', 'Date Completed',
                ]);

                $query = ScreeningAssessment::with(['child'])
                    ->where('assessment_status', 'completed')
                    ->when($reportType === 'high_risk', fn ($q) => $q->where('risk_level', 'High Risk'))
                    ->when($reportType === 'medium_risk', fn ($q) => $q->where('risk_level', 'Medium Risk'))
                    ->when($startDate && $endDate, fn ($q) => $q->whereBetween('date_completed', [
                        $startDate->toDateString(),
                        $endDate->toDateString(),
                    ]));

                foreach ($query->orderByDesc('date_completed')->get() as $item) {
                    fputcsv($handle, [
                        $item->assessment_id,
                        $item->child?->c_name ?? '-',
                        $item->child?->gender ?? '-',
                        $item->total_score,
                        $item->risk_level,
                        $item->assessment_status,
                        $item->date_completed,
                    ]);
                }
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }
}