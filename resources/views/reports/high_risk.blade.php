@extends('layouts.aware_admin')

@section('title', 'High-Risk Children Report')
@section('page_title', 'High-Risk Children Report')
@section('page_subtitle', 'Completed screenings classified as High Risk, with child details and parent contacts')

@section('content')
@php $range = array_filter(['start_date' => $start, 'end_date' => $end]); @endphp

@include('reports.partials.date_filter', ['action' => route('reports.high_risk')])

<section class="bg-white rounded-2xl border border-slate-200 shadow-sm mt-6">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 border-b border-slate-100">
        <div>
            <h2 class="font-semibold text-slate-800">High-Risk Cases <span class="ml-1 text-sm font-medium text-slate-500">({{ $rows->count() }})</span></h2>
            <p class="text-xs text-slate-500">Generated {{ now()->format('d M Y, h:i A') }}</p>
        </div>
        @if ($rows->isNotEmpty())
            <a href="{{ route('reports.high_risk.pdf', $range) }}"
               class="inline-flex items-center gap-2 bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm no-print">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M6 20h12a2 2 0 002-2V8l-6-6H6a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Export PDF
            </a>
        @endif
    </div>

    @if ($rows->isEmpty())
        <div class="px-6 py-16 text-center">
            <div class="mx-auto w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">✓</div>
            <p class="font-semibold text-slate-700">No high-risk cases found</p>
            <p class="text-sm text-slate-500 mt-1">There are no completed High Risk screenings for the selected period.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left px-4 py-3">Assessment</th>
                        <th class="text-left px-4 py-3">Child</th>
                        <th class="text-left px-4 py-3">Age / Gender</th>
                        <th class="text-left px-4 py-3">IC No.</th>
                        <th class="text-left px-4 py-3">Medical History</th>
                        <th class="text-left px-4 py-3">Screening</th>
                        <th class="text-left px-4 py-3">Parent / Guardian</th>
                        <th class="text-left px-4 py-3">Contact</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 align-top">
                    @foreach ($rows as $row)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-700">#{{ $row->assessment_id }}</div>
                                <div class="text-xs text-slate-500">{{ ucwords(str_replace('_', ' ', $row->assessment_status)) }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('reports.records.child', $row->child_id) }}" class="font-semibold text-slate-800 hover:text-teal-primary">{{ $row->c_name }}</a>
                                <div class="text-xs text-slate-500">ID {{ $row->child_id }} · DOB {{ \Carbon\Carbon::parse($row->date_of_birth)->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $row->age }}<div class="text-xs text-slate-500">{{ $row->gender }}</div></td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $row->ic_num }}</td>
                            <td class="px-4 py-3 max-w-[14rem] text-slate-600">{{ $row->medical_history ?: '—' }}</td>
                            <td class="px-4 py-3">
                                @include('reports.partials.badges', ['type' => 'risk', 'value' => $row->risk_level])
                                <div class="text-xs text-slate-600 mt-1">Score <strong>{{ $row->total_score }}/20</strong></div>
                                <div class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($row->date_completed)->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800">{{ $row->u_name ?? '—' }}</div>
                                <div class="text-xs text-slate-500">{{ $row->parent_id }} · {{ $row->relationship_to_child }}</div>
                                <div class="text-xs text-slate-500">@ {{ $row->username ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800">{{ $row->contact_no }}</div>
                                @if ($row->u_email)<div class="text-xs text-slate-600">{{ $row->u_email }}</div>@endif
                                <div class="text-xs text-slate-500 max-w-[14rem]">{{ $row->address }}</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
