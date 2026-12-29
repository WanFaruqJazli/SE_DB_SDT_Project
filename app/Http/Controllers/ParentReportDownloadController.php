<?php

namespace App\Http\Controllers;

use App\Models\ParentProfile;
use App\Models\Report;
use App\Services\GeneratedReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ParentReportDownloadController extends Controller
{
    public function __construct(private readonly GeneratedReportService $reports) {}

    public function index(Request $request): View
    {
        $reports = Report::forParent($this->parent($request))
            ->with('assessments.child')->orderByDesc('report_id')->paginate(12);

        return view('reports.parent_downloads', compact('reports'));
    }

    public function download(Request $request, int $reportId): Response
    {
        $report = Report::forParent($this->parent($request))->findOrFail($reportId);

        return $this->reports->download($report, $request->user(), $request);
    }

    private function parent(Request $request): ParentProfile
    {
        $profile = $request->user()->parentProfile;
        abort_unless($profile, 403, 'No parent profile is linked to this account.');

        return $profile;
    }
}
