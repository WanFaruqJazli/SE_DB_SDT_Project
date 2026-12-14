<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>High-Risk Children Report</title>
    <style>
        @page { margin: 28px 30px 40px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9.5px; color: #1E293B; }
        .header { border-bottom: 3px solid #2B7A96; padding-bottom: 8px; margin-bottom: 12px; }
        .org { font-size: 15px; font-weight: bold; color: #2B7A96; }
        .system { font-size: 10px; color: #475569; margin-top: 2px; }
        .title { font-size: 17px; font-weight: bold; margin-top: 8px; }
        .meta { width: 100%; margin-bottom: 10px; font-size: 9px; color: #475569; }
        .meta td { padding: 1px 0; }
        table.report { width: 100%; border-collapse: collapse; }
        table.report th { background: #2B7A96; color: #fff; text-align: left; padding: 6px 5px; font-size: 8.5px; text-transform: uppercase; }
        table.report td { border-bottom: 1px solid #CBD5E1; padding: 6px 5px; vertical-align: top; }
        table.report tr:nth-child(even) td { background: #F1F5F9; }
        .muted { color: #64748B; font-size: 8.5px; }
        .risk { color: #BE123C; font-weight: bold; }
        .empty { padding: 30px; text-align: center; font-size: 12px; border: 1px dashed #94A3B8; }
        .footer { position: fixed; bottom: -26px; left: 0; right: 0; font-size: 8px; color: #64748B; border-top: 1px solid #CBD5E1; padding-top: 4px; }
        .confidential { color: #BE123C; font-weight: bold; }
    </style>
</head>
<body>
    <div class="footer">
        <span class="confidential">CONFIDENTIAL</span> — contains child and parent personal data. For authorised Excellent Synergy Resources staff only.
        Generated {{ $generatedAt->format('d M Y, h:i A') }} by {{ $generatedBy }}.
    </div>

    <div class="header">
        <div class="org">Excellent Synergy Resources</div>
        <div class="system">Autism Early Screening Support System</div>
        <div class="title">High-Risk Children Report</div>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Report generated:</strong> {{ $generatedAt->format('d M Y, h:i A') }}</td>
            <td><strong>Prepared by:</strong> {{ $generatedBy }} ({{ $admin->admin_id }})</td>
        </tr>
        <tr>
            <td><strong>Period:</strong>
                {{ $start ? \Carbon\Carbon::parse($start)->format('d M Y') : 'All records' }}
                @if ($start || $end) – {{ $end ? \Carbon\Carbon::parse($end)->format('d M Y') : 'today' }} @endif
            </td>
            <td><strong>Total high-risk cases:</strong> {{ $rows->count() }}</td>
        </tr>
    </table>

    @if ($rows->isEmpty())
        <div class="empty">No high-risk cases found</div>
    @else
        <table class="report">
            <thead>
                <tr>
                    <th style="width:4%">No.</th>
                    <th style="width:17%">Child Information</th>
                    <th style="width:10%">IC No.</th>
                    <th style="width:14%">Medical History</th>
                    <th style="width:14%">Screening Information</th>
                    <th style="width:17%">Parent / Guardian</th>
                    <th style="width:24%">Parent Contact Information</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <strong>{{ $row->c_name }}</strong><br>
                            <span class="muted">Child ID: {{ $row->child_id }}</span><br>
                            <span class="muted">DOB: {{ \Carbon\Carbon::parse($row->date_of_birth)->format('d M Y') }} ({{ $row->age }})</span><br>
                            <span class="muted">Gender: {{ $row->gender }}</span>
                        </td>
                        <td>{{ $row->ic_num }}</td>
                        <td>{{ $row->medical_history ?: '-' }}</td>
                        <td>
                            Assessment #{{ $row->assessment_id }}<br>
                            Date: {{ \Carbon\Carbon::parse($row->date_completed)->format('d M Y') }}<br>
                            Score: <strong>{{ $row->total_score }}/20</strong><br>
                            <span class="risk">{{ $row->risk_level }}</span>
                        </td>
                        <td>
                            <strong>{{ $row->u_name ?? '-' }}</strong><br>
                            <span class="muted">Parent ID: {{ $row->parent_id }}</span><br>
                            <span class="muted">Relationship: {{ $row->relationship_to_child }}</span>
                        </td>
                        <td>
                            Tel: <strong>{{ $row->contact_no }}</strong><br>
                            @if ($row->u_email) Email: {{ $row->u_email }}<br>@endif
                            Address: {{ $row->address }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
