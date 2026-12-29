@extends('layouts.screening_portal')

@section('title', 'Results & History')
@section('page_title', 'Results & History')
@section('page_subtitle', 'Past M-CHAT-R screening assessments and risk level records')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('screening.reports.index') }}" class="rounded-lg bg-teal-primary px-4 py-2 text-sm font-semibold text-white">Download screening reports</a>
</div>
<div class="space-y-6">
    <!-- Filter Bar & New Screening CTA -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            @php
                $filters = [
                    'all' => 'All Results',
                    'Low Risk' => 'Low Risk',
                    'Medium Risk' => 'Medium Risk',
                    'High Risk' => 'High Risk',
                ];
            @endphp
            @foreach($filters as $key => $label)
                <a href="{{ route('screening.history', ['risk' => $key]) }}"
                   class="px-3.5 py-2 rounded-xl transition {{ $filterRisk === $key ? 'bg-teal-primary text-white' : 'bg-ice text-slate-700 hover:bg-slate-200/70' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <a href="{{ route('screening.select') }}"
           class="px-4 py-2 rounded-xl bg-teal-primary text-white text-xs font-bold shadow-sm transition">
            + New Screening
        </a>
    </div>

    <!-- History Table -->
    @if($records->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200/90 p-12 text-center shadow-sm">
            <h3 class="text-base font-bold text-slate-800">No Screening Records Found</h3>
            <p class="text-sm text-slate-500 mt-1">Start an M-CHAT-R screening to view your child's assessment history here.</p>
            <a href="{{ route('screening.select') }}"
               class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-teal-primary text-white text-sm font-semibold">
                Start Screening Now
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-ice border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-6">Child Name</th>
                        <th class="py-3.5 px-6">Date</th>
                        <th class="py-3.5 px-6">Score</th>
                        <th class="py-3.5 px-6">Risk Level</th>
                        <th class="py-3.5 px-6 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($records as $item)
                        @php
                            $badge = match($item['risk_level']) {
                                'High Risk' => 'bg-rose-100 text-rose-800',
                                'Medium Risk' => 'bg-amber-100 text-amber-800',
                                default => 'bg-emerald-100 text-emerald-800',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6 font-semibold text-slate-800">
                                {{ $item['child_name'] }}
                                <span class="block text-xs font-normal text-slate-500">{{ $item['age_months'] }} months</span>
                            </td>
                            <td class="py-4 px-6 text-slate-600">{{ $item['date'] }}</td>
                            <td class="py-4 px-6 font-bold text-slate-800">{{ $item['score'] }} / 20</td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $badge }}">
                                    {{ $item['risk_level'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('screening.result', $item['assessment_id']) }}"
                                   class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-ice text-teal-primary hover:bg-slate-200/80 text-xs font-bold transition">
                                    View Report
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
