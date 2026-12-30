<div class="space-y-6">
    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Registered Children</div>
            <div class="text-3xl font-bold text-slate-800 mt-2">{{ $children->count() }}</div>
            <div class="text-xs text-slate-500 mt-1">Active profiles in your care</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Completed Screenings</div>
            <div class="text-3xl font-bold text-teal-primary mt-2">{{ $completedCount }}</div>
            <div class="text-xs text-slate-500 mt-1">M-CHAT-R assessments submitted</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Saved Drafts</div>
            <div class="text-3xl font-bold text-amber-600 mt-2">{{ $draftCount }}</div>
            <div class="text-xs text-slate-500 mt-1">Ready to resume anytime</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pending Follow-Ups</div>
            <div class="text-3xl font-bold text-rose-600 mt-2">{{ $pendingFollowUps }}</div>
            <div class="text-xs text-slate-500 mt-1">Recommended NGO/clinic reviews</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-slate-800">Quick Actions</h2>
            <p class="text-xs text-slate-500 mt-0.5">Start a screening, add a child, or review past results</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('screening.select') }}"
               class="px-4 py-2 rounded-xl bg-teal-primary text-white text-xs font-semibold shadow-sm transition">
                + Start M-CHAT-R Screening
            </a>
            <a href="{{ route('children.create') }}"
               class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                + Register Child
            </a>
            <a href="{{ route('screening.history') }}"
               class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                View Screening History
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Children & Latest Screening Status -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-slate-800">My Children &amp; Latest Screening</h2>
                <a href="{{ route('children.index') }}" class="text-xs font-semibold text-teal-primary hover:underline">Manage all &rarr;</a>
            </div>

            @forelse ($children as $child)
                @php
                    $latest = $child->assessments->first();
                @endphp
                <div class="flex flex-wrap items-center justify-between gap-4 py-3.5 border-b border-slate-100 last:border-0">
                    <div>
                        <div class="font-semibold text-slate-800 text-sm">{{ $child->c_name }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            @if ($latest)
                                @if ($latest->assessment_status === 'in_progress')
                                    Draft in progress &bull; Resume screening
                                @else
                                    Score: <strong>{{ $latest->total_score }}/20</strong> &bull; {{ $latest->date_completed }}
                                @endif
                            @else
                                No screening taken yet
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($latest && $latest->assessment_status === 'completed')
                            @php
                                $badgeClass = match ($latest->risk_level) {
                                    'High Risk' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'Medium Risk' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                {{ $latest->risk_level }}
                            </span>
                            <a href="{{ route('screening.result', $latest->assessment_id) }}"
                               class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Result
                            </a>
                        @else
                            <a href="{{ route('screening.create', $child->child_id) }}"
                               class="px-3 py-1.5 rounded-lg bg-teal-primary text-white text-xs font-semibold">
                                {{ $latest ? 'Resume Draft' : 'Screen Now' }}
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-xs text-slate-500">
                    No children registered yet. <a href="{{ route('children.create') }}" class="text-teal-primary font-semibold underline">Register your first child</a> to begin M-CHAT-R screening.
                </div>
            @endforelse
        </div>

        <!-- Recent Notifications & Tips -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-slate-800">Recent Notifications</h2>
                    <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-teal-primary hover:underline">See all</a>
                </div>
                <div class="space-y-3">
                    @forelse ($recentNotifications as $notif)
                        <div class="p-3 rounded-xl {{ $notif->n_status === 'unread' ? 'bg-ice/70 border border-slate-200' : 'bg-slate-50' }}">
                            <div class="text-xs font-semibold text-slate-800 line-clamp-2">{{ $notif->n_message }}</div>
                            <div class="text-[11px] text-slate-500 mt-1">{{ $notif->n_date }} &bull; {{ ucfirst($notif->n_type) }}</div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No notifications yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-ice rounded-2xl border border-slate-200 p-5">
                <div class="text-xs font-bold text-teal-primary uppercase tracking-wider">M-CHAT-R Guide</div>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    <strong>0–2:</strong> Low Risk &bull; <strong>3–7:</strong> Medium Risk (Follow-Up) &bull; <strong>8–20:</strong> High Risk (Specialist Evaluation).
                </p>
            </div>
        </div>
    </div>
</div>