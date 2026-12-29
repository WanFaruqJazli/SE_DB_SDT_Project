<?php

namespace App\Services;

use App\Models\NGOAdmin;
use App\Models\Report;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class GeneratedReportService
{
    public function __construct(private readonly ReportService $reports) {}

    public function generate(
        NGOAdmin $admin,
        string $type,
        ?string $start = null,
        ?string $end = null,
        ?int $childId = null,
        ?int $assessmentId = null,
    ): Report {
        $generatedAt = now();
        $generatedBy = $admin->user->u_name ?? $admin->username;
        $reportName = Report::TYPES[$type];
        $childScoped = in_array($type, Report::PARENT_TYPES, true);

        if ($type === 'high-risk-children') {
            $rows = $this->reports->highRiskChildren($start, $end);
            $pdf = Pdf::loadView('reports.pdf.high_risk', compact('rows', 'start', 'end', 'generatedAt', 'generatedBy', 'admin'));
        } else {
            $childId = $type === 'child-screening-history' ? $childId : null;
            $assessmentId = $type === 'mchat-assessment' ? $assessmentId : null;
            if ($childScoped && ! $childId && ! $assessmentId) {
                $field = $type === 'mchat-assessment' ? 'assessment_id' : 'child_id';

                throw ValidationException::withMessages([$field => 'Select a child or assessment before generating the report.']);
            }

            $rows = $this->reports->assessmentsForExport($start, $end, $childId, $assessmentId);
            if ($type === 'referral-follow-up') {
                $rows = $rows->whereNotNull('recommendation_id')->values();
            }
            if ($childScoped && $rows->isEmpty()) {
                $field = $type === 'mchat-assessment' ? 'assessment_id' : 'child_id';

                throw ValidationException::withMessages([$field => 'No completed screenings match the selected report.']);
            }

            $answers = $type === 'mchat-assessment'
                ? DB::table('assessment_answers as answer')
                    ->join('questions as question', 'question.question_id', '=', 'answer.question_id')
                    ->where('answer.assessment_id', $assessmentId)
                    ->orderBy('question.question_order')
                    ->get(['question.question_order', 'question.question_text', 'answer.parent_answer'])
                : collect();
            $riskCounts = $rows->countBy('risk_level');
            $followUps = $type === 'referral-follow-up'
                ? $this->reports->referralHistoryForExport($rows->pluck('recommendation_id')->all())
                : collect();

            $pdf = Pdf::loadView('reports.pdf.generated', compact(
                'type', 'reportName', 'rows', 'start', 'end', 'generatedAt', 'generatedBy',
                'answers', 'riskCounts', 'followUps',
            ));
        }

        $path = 'reports/'.Str::uuid().'.pdf';
        $disk = Storage::disk('local');

        if (! $disk->put($path, $pdf->setPaper('a4', $childScoped ? 'portrait' : 'landscape')->output(), 'private')) {
            throw new RuntimeException('Unable to store the generated report.');
        }

        try {
            return DB::transaction(function () use ($admin, $type, $reportName, $childScoped, $start, $end, $path, $generatedAt, $rows) {
                $report = Report::create([
                    'username' => $admin->username,
                    'report_type' => $type,
                    'report_name' => $reportName,
                    'report_scope' => $childScoped ? 'child' : 'organisation',
                    'start_date' => $start,
                    'end_date' => $end,
                    'file_format' => 'pdf',
                    'file_path' => $path,
                    'generated_at' => $generatedAt,
                ]);

                foreach ($rows->pluck('assessment_id')->unique()->chunk(300) as $assessmentIds) {
                    $report->assessments()->attach($assessmentIds->values()->all());
                }

                return $report;
            });
        } catch (Throwable $failure) {
            $disk->delete($path);

            throw $failure;
        }
    }

    public function download(Report $report, User $user, Request $request): Response
    {
        $stream = Storage::disk('local')->readStream($report->file_path);
        abort_unless(is_resource($stream), 404, 'The report file is unavailable.');
        $size = fstat($stream)['size'] ?? 0;
        if ($size < 1) {
            fclose($stream);

            abort(404, 'The report file is unavailable.');
        }

        $headers = ['Content-Type' => 'application/pdf', 'Content-Length' => (string) $size, 'Cache-Control' => 'private, no-store'];
        if ($request->isMethod('HEAD')) {
            fclose($stream);

            return response('', 200, $headers);
        }

        return response()->streamDownload(function () use ($report, $user, $stream, $size) {
            try {
                $bytes = fpassthru($stream);
            } finally {
                fclose($stream);
            }

            if ($bytes === $size && ! connection_aborted()) {
                DB::table('report_download_histories')->insert([
                    'report_id' => $report->report_id,
                    'username' => $user->username,
                    'downloaded_at' => now(),
                ]);
            }
        }, $report->filename(), $headers);
    }
}
