@extends('layouts.screening_portal')

@section('title', 'Screening Result — ' . $record['child_name'])
@section('page_title', 'M-CHAT-R Screening Result')
@section('page_subtitle', 'Assessment summary and clinical guidance for ' . $record['child_name'])

@section('content')
@php
    $risk = $record['risk_level'];
    $theme = match($risk) {
        'High Risk' => [
            'bg' => 'bg-rose-50',
            'border' => 'border-rose-300',
            'badge' => 'bg-rose-600 text-white',
            'scoreText' => 'text-rose-700',
            'range' => 'Score Range: 8 – 20 (High Risk)',
            'heading' => 'Immediate Specialist Evaluation Recommended',
        ],
        'Medium Risk' => [
            'bg' => 'bg-amber-50',
            'border' => 'border-amber-300',
            'badge' => 'bg-amber-500 text-white',
            'scoreText' => 'text-amber-700',
            'range' => 'Score Range: 3 – 7 (Medium Risk)',
            'heading' => 'Follow-Up Consultation Recommended',
        ],
        default => [
            'bg' => 'bg-emerald-50',
            'border' => 'border-emerald-300',
            'badge' => 'bg-emerald-600 text-white',
            'scoreText' => 'text-emerald-700',
            'range' => 'Score Range: 0 – 2 (Low Risk)',
            'heading' => 'Typical Developmental Screening Result',
        ],
    };
@endphp

<div class="space-y-6">
    <!-- Top Risk Summary Card (SDD 6.2.2.5 - 6.2.2.7) -->
    <div class="{{ $theme['bg'] }} border {{ $theme['border'] }} rounded-2xl p-8 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-6">
            <div>
                <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $theme['badge'] }}">
                    {{ $risk }}
                </span>
                <h2 class="text-2xl font-bold text-slate-800 mt-3">{{ $theme['heading'] }}</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Child: <strong>{{ $record['child_name'] }}</strong> ({{ $record['age_months'] }} months) &bull;
                    Completed on {{ $record['date'] }}
                </p>
            </div>

            <!-- Score Circle Box -->
            <div class="bg-white rounded-2xl px-6 py-4 border border-slate-200/80 text-center shadow-xs shrink-0">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Score</div>
                <div class="text-3xl font-extrabold {{ $theme['scoreText'] }} mt-1">
                    {{ $record['score'] }} <span class="text-base font-semibold text-slate-400">/ 20</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1">{{ $theme['range'] }}</div>
            </div>
        </div>

        <!-- Recommendation Box -->
        <div class="mt-6 bg-white/90 rounded-xl p-5 border border-slate-200/80">
            <h3 class="text-sm font-bold text-slate-800 mb-1.5">Recommended Next Steps</h3>
            <p class="text-sm text-slate-700 leading-relaxed">
                {{ $record['recommendation'] }}
            </p>
        </div>
    </div>

    <!-- Risk Scale Legend Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm">
        <h3 class="text-sm font-bold text-slate-800 mb-4">M-CHAT-R Risk Classification Guide</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200">
                <div class="font-bold text-emerald-800">Low Risk (Score 0–2)</div>
                <p class="text-slate-600 mt-1">No immediate follow-up needed unless other concerns exist.</p>
            </div>
            <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                <div class="font-bold text-amber-800">Medium Risk (Score 3–7)</div>
                <p class="text-slate-600 mt-1">Administer Follow-Up interview with a healthcare provider.</p>
            </div>
            <div class="p-4 rounded-xl bg-rose-50/70 border border-rose-200">
                <div class="font-bold text-rose-800">High Risk (Score 8–20)</div>
                <p class="text-slate-600 mt-1">Refer immediately for diagnostic evaluation and early intervention.</p>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('screening.select') }}"
           class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-sm font-semibold transition">
            &larr; Back to Child Selection
        </a>

        <div class="flex items-center gap-3">
            <a href="{{ route('screening.create', $record['child_id']) }}"
               class="px-5 py-2.5 rounded-xl bg-ice text-teal-primary hover:bg-slate-200/80 text-sm font-semibold transition">
                Retake Screening
            </a>
            <a href="{{ route('screening.history') }}"
               class="px-5 py-2.5 rounded-xl bg-teal-primary text-white text-sm font-semibold shadow-sm transition">
                View Results &amp; History
            </a>
        </div>
    </div>
</div>
@endsection