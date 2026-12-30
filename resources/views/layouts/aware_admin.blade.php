<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Reports') — AWARE Admin Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            overflow: hidden !important;
            font-family: 'Inter', sans-serif;
            background-color: #F7F5F0;
            color: #1E293B;
        }
        #aware-sidebar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 256px !important;
            height: 100vh !important;
            background-color: #EBF1F4;
            border-right: 1px solid rgba(203, 213, 225, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-y: auto;
            z-index: 40;
        }
        #aware-main-wrapper {
            position: fixed !important;
            top: 0 !important;
            left: 256px !important;
            right: 0 !important;
            bottom: 0 !important;
            height: 100vh !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            background-color: #F7F5F0;
        }
        .bg-ice { background-color: #EBF1F4; }
        .bg-teal-primary { background-color: #2B7A96; }
        .bg-teal-primary:hover,
        .hover\:bg-teal-dark:hover { background-color: #23657D; }
        .text-teal-primary { color: #2B7A96; }
        .border-teal-primary { border-color: #2B7A96; }
        @media print {
            html, body { height: auto !important; overflow: visible !important; background: #fff !important; }
            #aware-sidebar, .no-print { display: none !important; }
            #aware-main-wrapper { position: static !important; left: 0 !important; height: auto !important; overflow: visible !important; }
        }
    </style>
    @stack('head')
</head>
<body class="antialiased">
@php
    $authUser = Auth::user();
    $displayName = $authUser?->u_name ?? $authUser?->full_name ?? $authUser?->name ?? $authUser?->username ?? 'Administrator';
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('') ?: 'A';

    $dashboardUrl = Route::has('dashboard') ? route('dashboard') : url('/dashboard');
    $notificationsUrl = Route::has('notifications.index') ? route('notifications.index') : url('/notifications');

    $unreadNotificationCount = 0;
    if ($authUser) {
        $navRecipient = \App\Models\NotificationRecipient::firstOrCreate(
            ['username' => $authUser->username],
            [
                'r_name'        => $displayName,
                'r_email'       => $authUser->u_email ?? ($authUser->username . '@aware.local'),
                'date_received' => now()->toDateString(),
                'time_received' => now()->toTimeString(),
            ]
        );
        $unreadNotificationCount = $navRecipient->notifications()->where('n_status', 'unread')->count();
    }
@endphp

    <!-- Locked Left Sidebar (Aligned with NGO Admin Dashboard) -->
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
                        NGO ADMIN PORTAL
                    </span>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 text-sm font-medium">
                <!-- Dashboard & Profile -->
                <a href="{{ $dashboardUrl }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard &amp; Profile</span>
                </a>

                <!-- Child Profiles -->
                <a href="{{ route('children.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('children.*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Child Profiles</span>
                </a>

                <!-- M-CHAT-R Questions -->
                <a href="{{ route('questions.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('questions.*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>M-CHAT-R Questions</span>
                </a>

                <!-- Reports & Analytics -->
                <a href="{{ route('reports.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.dashboard') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Reports &amp; Analytics</span>
                </a>

                <!-- High-Risk Cases -->
                <a href="{{ route('reports.high_risk') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.high_risk*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>High-Risk Cases</span>
                </a>

                <!-- Screening Records -->
                <a href="{{ route('reports.records') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.records*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Screening Records</span>
                </a>

                <!-- Referral Follow-Up -->
                <a href="{{ route('reports.referrals.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reports.referrals*') ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Referral Follow-Up</span>
                </a>

                <!-- Notifications -->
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
            </nav>
        </div>

        <div class="p-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-white border border-slate-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition shadow-sm">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Independently Scrollable Right Panel -->
    <div id="aware-main-wrapper">
        <header class="bg-white/95 backdrop-blur border-b border-slate-200/70 px-8 py-4 flex items-center justify-between sticky top-0 z-20 no-print">
            <div>
                <h1 class="text-xl font-bold text-slate-800">@yield('page_title', 'Reports & Analytics')</h1>
                <p class="text-xs text-slate-500 mt-0.5">@yield('page_subtitle', 'Autism Early Screening Support System')</p>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ $notificationsUrl }}"
                   class="relative p-2 rounded-full text-slate-500 hover:bg-slate-100 transition"
                   title="Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if ($unreadNotificationCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white shadow-sm">
                            {{ $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200 select-none">
                    <div class="w-9 h-9 rounded-full bg-teal-primary text-white font-bold text-xs flex items-center justify-center">
                        {{ $initials }}
                    </div>
                    <div class="text-xs leading-tight">
                        <div class="font-semibold text-slate-800">{{ $displayName }}</div>
                        <div class="text-slate-500">NGO Administrator</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-8 max-w-7xl w-full mx-auto pb-24">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>