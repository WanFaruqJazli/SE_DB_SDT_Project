@extends('layouts.screening_portal')

@php
    $user = Auth::user();
    $isParent = ($user->u_role ?? 'parent') === 'parent';

    if ($isParent) {
        // Resolve integer parent_id from the `parents` table via `username`
        $parentRecord = \Illuminate\Support\Facades\Schema::hasTable('parents')
            ? \Illuminate\Support\Facades\DB::table('parents')->where('username', $user->username)->first()
            : null;

        $childrenQuery = \App\Models\ChildProfile::query();
        if ($parentRecord && isset($parentRecord->parent_id)) {
            $childrenQuery->where('parent_id', $parentRecord->parent_id);
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('child_profiles', 'parent_id')) {
            $childrenQuery->where('parent_id', $user->username);
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('child_profiles', 'username')) {
            $childrenQuery->where('username', $user->username);
        }

        $children = $childrenQuery->get();
        $childIds = $children->pluck('child_id');
        $assessmentCount = \App\Models\ScreeningAssessment::whereIn('child_id', $childIds)->count();
    } else {
        $totalChildren = \App\Models\ChildProfile::count();
        $totalScreenings = \App\Models\ScreeningAssessment::count();

        $riskCol = \Illuminate\Support\Facades\Schema::hasColumn('screening_assessments', 'risk_level')
            ? 'risk_level'
            : (\Illuminate\Support\Facades\Schema::hasColumn('screening_assessments', 'riskLevel') ? 'riskLevel' : 'risk_level');
        $highRiskCount = \App\Models\ScreeningAssessment::where($riskCol, 'High Risk')->count();

        $referralCol = \Illuminate\Support\Facades\Schema::hasColumn('referral_recommendations', 'referral_status')
            ? 'referral_status'
            : (\Illuminate\Support\Facades\Schema::hasColumn('referral_recommendations', 'referralStatus') ? 'referralStatus' : 'status');
        $pendingReferrals = \App\Models\ReferralRecommendation::where($referralCol, 'Pending')->count();
    }
@endphp

@section('title', $isParent ? 'Parent Dashboard' : 'NGO Admin Dashboard')
@section('page_title', $isParent ? 'Parent Dashboard' : 'NGO Admin Dashboard')
@section('page_subtitle', $isParent
    ? 'Welcome back, ' . ($user->u_name ?? $user->username) . ' — manage your child profiles, screenings, and communication boards'
    : 'Monitor child profiles, M-CHAT-R screening outcomes, and referral follow-up statuses')

@section('content')
<div class="space-y-6">

    @if ($isParent)
        <!-- Top Summary Stat Cards (SDD Figure 6.2.1.4) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-ice text-teal-primary font-bold text-2xl flex items-center justify-center shrink-0">
                    {{ $children->count() }}
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Child Profile</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Registered child profiles under your account</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-ice text-teal-primary font-bold text-2xl flex items-center justify-center shrink-0">
                    {{ $assessmentCount }}
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">M-CHAT-R Assessments</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Completed and saved developmental screenings</p>
                </div>
            </div>
        </div>

        <!-- My Children Panel (SDD Figure 6.2.1.4) -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-base font-bold text-slate-800">My children</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Quick access to child profiles, screenings, and communication boards</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('children.index') }}"
                       class="px-3.5 py-2 rounded-xl border border-slate-200 bg-ice/60 hover:bg-ice text-teal-primary text-xs font-semibold transition">
                        Manage Child Profiles &rarr;
                    </a>
                </div>
            </div>

            @if ($children->isEmpty())
                <div class="bg-ice/60 border border-slate-200/80 rounded-2xl p-8 text-center">
                    <h3 class="text-sm font-bold text-slate-800">No Child Profiles Yet</h3>
                    <p class="text-xs text-slate-500 mt-1">Register your child's profile to start M-CHAT-R screening and communication boards.</p>
                    <a href="{{ route('children.create') }}"
                       class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-teal-primary text-white text-xs font-semibold shadow-sm transition">
                        + Add Child Profile
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($children as $child)
                        @php
                            $childName = $child->full_name ?? $child->c_name ?? $child->child_name ?? 'Child';
                            $dob = $child->date_of_birth ?? $child->c_dob ?? null;
                        @endphp
                        <div class="rounded-2xl border border-slate-200/80 bg-[#FBFDFA] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-slate-300 transition">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-ice text-teal-primary font-bold text-base flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($childName, 0, 1)) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-800 text-sm">{{ $childName }}</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        @if ($dob)
                                            DOB: {{ \Carbon\Carbon::parse($dob)->format('d M Y') }} ({{ \Carbon\Carbon::parse($dob)->age }} yrs)
                                        @else
                                            Child Profile #{{ $child->child_id }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5">
                                <a href="{{ route('screening.create', $child->child_id) }}"
                                   class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                                    Start Screening
                                </a>
                                <a href="{{ route('children.show', $child->child_id) }}"
                                   class="px-4 py-2 rounded-xl bg-teal-primary text-white text-xs font-semibold shadow-sm transition">
                                    View profile
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    @else
        <!-- NGO Admin Dashboard (SDD Figure 6.2.4.5) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-ice text-teal-primary font-bold text-xl flex items-center justify-center shrink-0">
                    {{ $totalChildren }}
                </div>
                <div>
                    <div class="text-xs font-bold text-slate-800">Registered Children</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">Total child profiles</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-ice text-teal-primary font-bold text-xl flex items-center justify-center shrink-0">
                    {{ $totalScreenings }}
                </div>
                <div>
                    <div class="text-xs font-bold text-slate-800">Total Screenings</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">M-CHAT-R assessments</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-800 font-bold text-xl flex items-center justify-center shrink-0">
                    {{ $highRiskCount }}
                </div>
                <div>
                    <div class="text-xs font-bold text-slate-800">High-Risk Cases</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">Priority follow-up</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-800 font-bold text-xl flex items-center justify-center shrink-0">
                    {{ $pendingReferrals }}
                </div>
                <div>
                    <div class="text-xs font-bold text-slate-800">Pending Referrals</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">Awaiting action</div>
                </div>
            </div>
        </div>

        <!-- NGO Admin Quick Action Panel -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-800">Reports &amp; Analytics Overview</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Monitor screening outcomes, high-risk cases, and referral follow-up statuses</p>
                </div>
                <a href="{{ route('reports.dashboard') }}" class="text-xs font-semibold text-teal-primary hover:underline">
                    Open Full Analytics &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <a href="{{ route('reports.dashboard') }}"
                   class="p-4 rounded-2xl border border-slate-200/80 bg-ice/40 hover:bg-ice transition block">
                    <div class="text-sm font-bold text-slate-800">Analytics Dashboard</div>
                    <p class="text-xs text-slate-500 mt-1">View screening summaries and risk level distributions.</p>
                </a>

                <a href="{{ route('reports.high_risk') }}"
                   class="p-4 rounded-2xl border border-rose-200/80 bg-rose-50/50 hover:bg-rose-50 transition block">
                    <div class="text-sm font-bold text-rose-900">High-Risk Child Cases</div>
                    <p class="text-xs text-rose-700/80 mt-1">Review flagged children and export PDF reports.</p>
                </a>

                <a href="{{ route('reports.referrals.index') }}"
                   class="p-4 rounded-2xl border border-amber-200/80 bg-amber-50/50 hover:bg-amber-50 transition block">
                    <div class="text-sm font-bold text-amber-900">Referral Follow-Ups</div>
                    <p class="text-xs text-amber-700/80 mt-1">Track and update pending specialist referrals.</p>
                </a>
            </div>
        </div>
    @endif

</div>
@endsection