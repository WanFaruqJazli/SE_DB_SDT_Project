<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportName }}</title>
    <style>
        @page { margin: 32px; }
        body { color: #1e293b; font: 10px DejaVu Sans, sans-serif; }
        h1 { margin: 8px 0; font-size: 18px; }
        h2 { font-size: 13px; margin-top: 20px; }
        header { border-bottom: 2px solid #2b7a96; padding-bottom: 8px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { padding: 6px; text-align: left; border-bottom: 1px solid #cbd5e1; vertical-align: top; }
        th { background: #2b7a96; color: white; }
        tr:nth-child(even) { background: #f1f5f9; }
        .meta { color: #475569; }
    </style>
</head>
<body>
    <header>
        <strong>Excellent Synergy Resources</strong>
        <h1>{{ $reportName }}</h1>
        <p class="meta">Generated {{ $generatedAt->format('d M Y, h:i A') }} by {{ $generatedBy }}</p>
        @if ($start || $end)
            <p class="meta">Period {{ $start ?? 'From first record' }} to {{ $end ?? 'Latest record' }}</p>
        @endif
    </header>

    @if ($type === 'screening-summary')
        <h2>{{ $rows->count() }} completed screenings</h2>
        <table>
            <thead><tr><th>Risk level</th><th>Completed screenings</th></tr></thead>
            <tbody>
                @foreach (\App\Services\ReportService::RISK_LEVELS as $level)
                    <tr><td>{{ $level }}</td><td>{{ $riskCounts->get($level, 0) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @else
        <table>
            <thead><tr><th>Assessment</th><th>Child</th><th>Completed</th><th>Score</th><th>Risk</th>
                @if ($type === 'referral-follow-up')<th>Referral status</th><th>Follow-up action</th>@endif
            </tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>#{{ $row->assessment_id }}</td><td>{{ $row->c_name }}</td><td>{{ $row->date_completed }}</td>
                        <td>{{ $row->total_score }}/20</td><td>{{ $row->risk_level }}</td>
                        @if ($type === 'referral-follow-up')
                            <td>#{{ $row->recommendation_id }} · {{ str($row->referral_status)->headline() }}</td>
                            <td>{{ $row->follow_up_action }}</td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $type === 'referral-follow-up' ? 7 : 5 }}">No matching records.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if ($type === 'mchat-assessment')
        @if (filled($rows->first()?->follow_up_action))
            <h2>Follow-up guidance</h2>
            <p>{{ $rows->first()->follow_up_action }}</p>
        @endif
        <h2>Questionnaire responses</h2>
        <table>
            <thead><tr><th>No.</th><th>Question</th><th>Answer</th></tr></thead>
            <tbody>
                @forelse ($answers as $answer)
                    <tr><td>{{ $answer->question_order }}</td><td>{{ $answer->question_text }}</td><td>{{ ucfirst($answer->parent_answer) }}</td></tr>
                @empty
                    <tr><td colspan="3">Individual answers are unavailable for this assessment.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if ($type === 'referral-follow-up' && $followUps->isNotEmpty())
        <h2>Follow-up history</h2>
        <table>
            <thead><tr><th>Referral</th><th>Updated at</th><th>Updated by</th><th>Previous status</th><th>New status</th><th>Remarks</th></tr></thead>
            <tbody>
                @foreach ($followUps as $recommendationId => $events)
                    @foreach ($events as $event)
                        <tr>
                            <td>#{{ $recommendationId }}</td><td>{{ $event->updated_at }}</td><td>{{ $event->actor_name }}</td>
                            <td>{{ $event->previous_status ? str($event->previous_status)->headline() : '—' }}</td>
                            <td>{{ str($event->new_status)->headline() }}</td><td>{{ $event->remarks ?: '—' }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
