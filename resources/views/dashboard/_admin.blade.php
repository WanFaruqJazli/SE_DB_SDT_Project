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
        <a href="{{ route('reports.dashboard') }}" class="p-4 rounded-2xl border border-slate-200/80 bg-ice/40 hover:bg-ice transition block">
            <div class="text-sm font-bold text-slate-800">Analytics Dashboard</div>
            <p class="text-xs text-slate-500 mt-1">View screening summaries and risk level distributions.</p>
        </a>

        <a href="{{ route('reports.high_risk') }}" class="p-4 rounded-2xl border border-rose-200/80 bg-rose-50/50 hover:bg-rose-50 transition block">
            <div class="text-sm font-bold text-rose-900">High-Risk Child Cases</div>
            <p class="text-xs text-rose-700/80 mt-1">Review flagged children and export PDF reports.</p>
        </a>

        <a href="{{ route('reports.referrals.index') }}" class="p-4 rounded-2xl border border-amber-200/80 bg-amber-50/50 hover:bg-amber-50 transition block">
            <div class="text-sm font-bold text-amber-900">Referral Follow-Ups</div>
            <p class="text-xs text-amber-700/80 mt-1">Track and update pending specialist referrals.</p>
        </a>
    </div>
</div>