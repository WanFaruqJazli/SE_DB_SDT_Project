@extends('layouts.aware_admin')

@section('title', 'Report Dashboard')
@section('page_title', 'Report Dashboard')
@section('page_subtitle', 'Completed M-CHAT-R screening statistics and risk distribution')

@section('content')
@php
    $colors = ['Low Risk' => '#10B981', 'Medium Risk' => '#F59E0B', 'High Risk' => '#E11D48'];
    $cards = [
        ['label' => 'Completed Screenings', 'value' => $stats['total'], 'tone' => 'text-slate-800', 'bar' => 'bg-teal-primary', 'testid' => 'stat-total'],
        ['label' => 'Low Risk', 'value' => $stats['low'], 'tone' => 'text-emerald-600', 'bar' => 'bg-emerald-500', 'testid' => 'stat-low'],
        ['label' => 'Medium Risk', 'value' => $stats['medium'], 'tone' => 'text-amber-600', 'bar' => 'bg-amber-500', 'testid' => 'stat-medium'],
        ['label' => 'High Risk', 'value' => $stats['high'], 'tone' => 'text-rose-600', 'bar' => 'bg-rose-600', 'testid' => 'stat-high'],
    ];
    $range = array_filter(['start_date' => $start, 'end_date' => $end]);
@endphp

@include('reports.partials.date_filter', ['action' => route('reports.dashboard')])

<section class="mt-5 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <div>
        <h2 class="font-semibold text-slate-800">Report Activity</h2>
        <p class="mt-1 text-sm text-slate-600">{{ $generatedCount }} generated · {{ $downloadCount }} downloads</p>
    </div>
    <a href="{{ route('reports.archive', $range) }}" class="rounded-lg bg-teal-primary px-4 py-2 text-sm font-semibold text-white">Generate reports and view downloads</a>
</section>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mt-6">
    @foreach ($cards as $card)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="h-1 {{ $card['bar'] }}"></div>
            <div class="p-5">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $card['label'] }}</div>
                <div class="mt-2 text-3xl font-bold {{ $card['tone'] }}" data-testid="{{ $card['testid'] }}">{{ number_format($card['value']) }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mt-6">
    <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800">Risk Distribution</h2>
        <p class="text-xs text-slate-500 mb-4">Share of completed screenings by risk level</p>

        @if ($stats['total'] === 0)
            <div class="h-48 flex items-center justify-center text-sm text-slate-500">No completed screenings in this period.</div>
        @else
            <div class="flex items-center gap-6">
                <svg viewBox="0 0 42 42" class="w-44 h-44 -rotate-90" role="img" aria-label="Risk distribution donut chart">
                    <circle cx="21" cy="21" r="15.915" fill="none" stroke="#F1F5F9" stroke-width="6"></circle>
                    @php $offset = 0; @endphp
                    @foreach ($stats['distribution'] as $level => $d)
                        @if ($d['count'] > 0)
                            <circle cx="21" cy="21" r="15.915" fill="none" stroke="{{ $colors[$level] }}" stroke-width="6"
                                    stroke-dasharray="{{ $d['percent'] }} {{ 100 - $d['percent'] }}" stroke-dashoffset="{{ -$offset }}">
                                <title>{{ $level }}: {{ $d['count'] }} ({{ $d['percent'] }}%)</title>
                            </circle>
                            @php $offset += $d['percent']; @endphp
                        @endif
                    @endforeach
                </svg>
                <ul class="space-y-3 text-sm">
                    @foreach ($stats['distribution'] as $level => $d)
                        <li class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-sm" style="background: {{ $colors[$level] }}"></span>
                            <span class="text-slate-700 w-24">{{ $level }}</span>
                            <span class="font-semibold text-slate-800">{{ $d['count'] }}</span>
                            <span class="text-slate-400 text-xs">({{ $d['percent'] }}%)</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    <section class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800">Cases by Risk Level</h2>
        <p class="text-xs text-slate-500 mb-5">Number of completed screenings per classification</p>
        @php $max = max(1, $stats['low'], $stats['medium'], $stats['high']); @endphp
        <div class="space-y-5">
            @foreach ($stats['distribution'] as $level => $d)
                <div>
                    <div class="flex justify-between text-sm mb-1.5">
                        <span class="font-medium text-slate-700">{{ $level }}</span>
                        <span class="font-semibold text-slate-800">{{ $d['count'] }}</span>
                    </div>
                    <div class="h-4 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full" style="width: {{ $d['count'] / $max * 100 }}%; background: {{ $colors[$level] }}"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 pt-5 border-t border-slate-100">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-800">All-time referral status</h3>
                <a href="{{ route('reports.referrals.index') }}" class="text-xs font-semibold text-teal-primary hover:underline">Manage referrals →</a>
            </div>
            <div class="grid grid-cols-3 gap-3 mt-3">
                @foreach ($referralCounts as $status => $count)
                    <a href="{{ route('reports.referrals.index', ['status' => $status]) }}" class="rounded-xl border border-slate-200 p-3 hover:bg-slate-50">
                        <div class="text-xs text-slate-500">{{ ucwords(str_replace('_', ' ', $status)) }}</div>
                        <div class="text-xl font-bold text-slate-800">{{ $count }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</div>

<section class="bg-white rounded-2xl border border-slate-200 shadow-sm mt-6">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
        <div>
            <h2 class="font-semibold text-slate-800">Latest Completed Screenings</h2>
            <p class="text-xs text-slate-500">Most recent records in the selected period</p>
        </div>
        <a href="{{ route('reports.high_risk', $range) }}" class="text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700 px-4 py-2 rounded-lg">View High-Risk Report</a>
    </div>
    @if ($recent->isEmpty())
        <p class="px-6 py-10 text-center text-sm text-slate-500">No completed screenings in this period.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left px-6 py-3">Assessment</th>
                        <th class="text-left px-6 py-3">Child</th>
                        <th class="text-left px-6 py-3">Date Completed</th>
                        <th class="text-left px-6 py-3">Score</th>
                        <th class="text-left px-6 py-3">Risk Level</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($recent as $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 text-slate-500">#{{ $row->assessment_id }}</td>
                            <td class="px-6 py-3"><a href="{{ route('reports.records.child', $row->child_id) }}" class="font-medium text-slate-800 hover:text-teal-primary">{{ $row->c_name }}</a></td>
                            <td class="px-6 py-3">{{ \Carbon\Carbon::parse($row->date_completed)->format('d M Y') }}</td>
                            <td class="px-6 py-3 font-semibold">{{ $row->total_score }}/20</td>
                            <td class="px-6 py-3">@include('reports.partials.badges', ['type' => 'risk', 'value' => $row->risk_level])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
