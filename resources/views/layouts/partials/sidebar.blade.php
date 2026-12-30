<aside id="aware-sidebar">
    <div>
        <div class="p-6 border-b border-slate-200/70">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-primary text-white flex items-center justify-center font-bold text-lg shadow-sm">
                    A
                </div>
                <div>
                    <div class="font-bold text-slate-800 tracking-tight leading-none">AWARE</div>
                    <div class="text-[11px] text-slate-500 mt-1">Excellent Synergy Resources</div>
                </div>
            </div>
            <div class="mt-4">
                <span class="inline-block px-2.5 py-1 text-[10px] font-bold tracking-wider uppercase rounded-md bg-white text-teal-primary border border-slate-200">
                    {{ $isParent ? 'PARENT PORTAL' : 'NGO ADMIN PORTAL' }}
                </span>
            </div>
        </div>

        <nav class="p-4 space-y-1.5 text-sm font-medium">
            <a href="{{ $dashboardUrl }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Dashboard &amp; Profile</span>
            </a>

            @if ($isParent)
                <a href="{{ route('children.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('children.*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>My Child Profiles</span>
                </a>

                <a href="{{ route('screening.select') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('screening.select', 'screening.create') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span>M-CHAT-R Screening</span>
                </a>

                <a href="{{ route('screening.history') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('screening.history', 'screening.result') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Results &amp; History</span>
                </a>

                <a href="{{ $notificationsUrl }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->is('notifications*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span>Notifications</span>
                    @if ($unreadNotificationCount > 0)
                        <span class="ml-auto inline-flex items-center justify-center rounded-full bg-rose-500 px-2 py-0.5 text-[11px] font-bold text-white shadow-sm">
                            {{ $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                <div class="comm-dropdown">
                    <a href="{{ route('communication.index') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('communication.*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            <span>Communication Boards</span>
                        </span>
                        <svg class="w-3.5 h-3.5 opacity-75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                    <div class="comm-submenu hidden flex-col gap-1 pl-6 pr-2 pt-1.5 pb-1">
                        <a href="{{ route('communication.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-white hover:text-teal-primary transition">Manage Boards</a>
                        <a href="{{ route('communication.custom_icons') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-white hover:text-teal-primary transition">My Custom Icons</a>
                        <a href="{{ route('communication.child') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-white hover:text-teal-primary transition">Switch to Child Mode</a>
                    </div>
                </div>
            @else
                <a href="{{ route('children.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('children.*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Child Profiles</span>
                </a>

                <a href="{{ route('questions.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('questions.*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>M-CHAT-R Questions</span>
                </a>

                <a href="{{ route('reports.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.dashboard') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Reports &amp; Analytics</span>
                </a>

                <a href="{{ route('reports.high_risk') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.high_risk*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>High-Risk Cases</span>
                </a>

                <a href="{{ route('reports.records') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.records*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Screening Records</span>
                </a>

                <a href="{{ route('reports.referrals.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.referrals*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Referral Follow-Up</span>
                </a>

                <a href="{{ $notificationsUrl }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->is('notifications*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span>Notifications</span>
                    @if ($unreadNotificationCount > 0)
                        <span class="ml-auto inline-flex items-center justify-center rounded-full bg-rose-500 px-2 py-0.5 text-[11px] font-bold text-white shadow-sm">
                            {{ $unreadNotificationCount }}
                        </span>
                    @endif
                </a>
            @endif
        </nav>
    </div>

    <div class="p-4 space-y-3">
        @if ($isParent)
            <div class="bg-white rounded-xl p-4 border border-slate-200/80 shadow-sm">
                <div class="flex items-center gap-2 text-teal-primary font-semibold text-xs mb-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Screening guidance</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Answer all 20 items based on your child's usual everyday behavior (16–30 months). You may save progress anytime.
                </p>
            </div>
        @endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-white border border-slate-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition shadow-sm">
                Logout
            </button>
        </form>
    </div>
</aside>