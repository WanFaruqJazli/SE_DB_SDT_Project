@extends('layouts.screening_portal')

@section('title', 'Select Child for Screening')
@section('page_title', 'M-CHAT-R Screening')
@section('page_subtitle', 'Step 1: Select a child profile to begin or resume a 20-item developmental screening')

@section('content')
@php
    $addChildUrl = Route::has('children.create')
        ? route('children.create')
        : (Route::has('parent.children.create') ? route('parent.children.create') : url('/children/create'));
@endphp

<div class="space-y-6">
    <!-- Instruction Banner -->
    <div class="bg-ice border border-slate-200/80 rounded-2xl p-5 flex items-start justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">Choose a Child to Screen</h2>
            <p class="text-sm text-slate-600 mt-1">
                The M-CHAT-R is designed for toddlers between <strong>16 and 30 months</strong> of age and takes about 5 minutes to complete.
            </p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white text-teal-primary border border-slate-200 shrink-0">
            20 Questions
        </span>
    </div>

    @if($children->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200/90 p-12 text-center shadow-sm">
            <h3 class="text-base font-bold text-slate-800">No Child Profiles Found</h3>
            <p class="text-sm text-slate-500 mt-1">Add a child profile first before starting an M-CHAT-R screening.</p>
            <a href="{{ $addChildUrl }}"
               class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-teal-primary text-white text-sm font-semibold shadow-sm transition">
                + Add Child Profile
            </a>
        </div>
    @else
        <!-- Child Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($children as $child)
                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-ice text-teal-primary font-bold text-lg flex items-center justify-center">
                                    {{ strtoupper(substr($child->full_name, 0, 1)) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-800 text-base">{{ $child->full_name }}</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        @if($child->age_months) {{ $child->age_months }} months old &bull; @endif
                                        {{ $child->gender ?? 'Child' }}
                                    </p>
                                </div>
                            </div>

                            @if($child->has_draft)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                    Draft ({{ $child->draft_count }}/20)
                                </span>
                            @elseif($child->last_risk)
                                @php
                                    $badgeClass = match($child->last_risk) {
                                        'High Risk' => 'bg-rose-100 text-rose-800',
                                        'Medium Risk' => 'bg-amber-100 text-amber-800',
                                        default => 'bg-emerald-100 text-emerald-800',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $child->last_risk }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                    Not Screened
                                </span>
                            @endif
                        </div>

                        <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-500 flex items-center justify-between">
                            <span>Last Screening:</span>
                            <span class="font-medium text-slate-700">{{ $child->last_date ?? 'No previous record' }}</span>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center gap-3">
                        <a href="{{ route('screening.create', $child->id_val) }}"
                           class="flex-1 text-center px-4 py-2.5 rounded-xl bg-teal-primary text-white text-sm font-semibold shadow-sm transition">
                            {{ $child->has_draft ? 'Resume Screening' : 'Start Screening' }}
                        </a>
                        @if($child->last_risk)
                            <a href="{{ route('screening.history') }}"
                               class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-medium transition">
                                History
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection