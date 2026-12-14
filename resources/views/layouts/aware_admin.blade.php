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
        body { font-family: 'Inter', sans-serif; background-color: #F7F5F0; color: #1E293B; }
        .bg-ice { background-color: #EBF1F4; }
        .bg-teal-primary { background-color: #2B7A96; }
        .hover\:bg-teal-dark:hover { background-color: #23657D; }
        .text-teal-primary { color: #2B7A96; }
        .border-teal-primary { border-color: #2B7A96; }
        @media print { #aware-sidebar, .no-print { display: none !important; } #aware-main { margin-left: 0 !important; } }
    </style>
    @stack('head')
</head>
<body class="antialiased">
@php
    $authUser = Auth::user();
    $displayName = $authUser?->u_name ?? $authUser?->username ?? 'Administrator';
    $initials = collect(explode(' ', trim($displayName)))->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('') ?: 'A';
    $nav = [
        ['route' => 'reports.dashboard', 'match' => 'reports.dashboard', 'label' => 'Report Dashboard',
         'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['route' => 'reports.high_risk', 'match' => 'reports.high_risk*', 'label' => 'High-Risk Report',
         'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
        ['route' => 'reports.records', 'match' => 'reports.records*', 'label' => 'Screening Records',
         'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['route' => 'reports.referrals.index', 'match' => 'reports.referrals.*', 'label' => 'Referral Follow-up',
         'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
    ];
@endphp

<aside id="aware-sidebar" class="fixed inset-y-0 left-0 w-64 bg-ice border-r border-slate-200 flex flex-col justify-between overflow-y-auto z-40">
    <div>
        <div class="p-6 border-b border-slate-200/70">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-primary text-white flex items-center justify-center font-bold text-lg shadow-sm">A</div>
                <div>
                    <div class="font-bold text-slate-800 tracking-tight leading-none">AWARE</div>
                    <div class="text-[11px] text-slate-500 mt-1">Excellent Synergy Resources</div>
                </div>
            </div>
            <span class="inline-block mt-4 px-2.5 py-1 text-[10px] font-bold tracking-wider uppercase rounded-md bg-white text-teal-primary border border-slate-200">NGO ADMIN PORTAL</span>
        </div>

        <nav class="p-4 space-y-1.5 text-sm font-medium">
            @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Home</span>
                </a>
            @endif
            @foreach ($nav as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ $active ? 'bg-teal-primary text-white shadow-sm' : 'text-slate-700 hover:bg-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="p-4 space-y-3">
        <div class="bg-white rounded-xl p-3 border border-slate-200/80 shadow-sm flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-teal-primary text-white flex items-center justify-center text-xs font-bold">{{ $initials }}</div>
            <div class="min-w-0">
                <div class="text-sm font-semibold text-slate-800 truncate">{{ $displayName }}</div>
                <div class="text-[11px] text-slate-500 truncate">{{ $admin->admin_position ?? 'NGO Administrator' }}</div>
            </div>
        </div>
        @if (Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-xs font-semibold text-slate-600 hover:text-slate-900 py-2 rounded-lg border border-slate-200 bg-white">Log out</button>
            </form>
        @endif
    </div>
</aside>

<div id="aware-main" class="ml-64 min-h-screen">
    <header class="bg-white/80 backdrop-blur border-b border-slate-200 px-8 py-5 sticky top-0 z-30 no-print">
        <h1 class="text-xl font-bold text-slate-800">@yield('page_title', 'Reports')</h1>
        <p class="text-xs text-slate-500 mt-0.5">@yield('page_subtitle', 'Autism Early Screening Support System')</p>
    </header>

    <main class="p-8 max-w-7xl">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
