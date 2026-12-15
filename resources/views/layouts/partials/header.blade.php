<header class="bg-white/95 backdrop-blur border-b border-slate-200/70 px-8 py-4 flex items-center justify-between sticky top-0 z-20">
    <div>
        <h1 class="text-xl font-bold text-slate-800">@yield('page_title', 'Dashboard')</h1>
        <p class="text-xs text-slate-500 mt-0.5">@yield('page_subtitle', 'Autism Wellness, Assessment, Recognition & Early Support')</p>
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
                <div class="text-slate-500">{{ $isParent ? 'Parent Account' : 'NGO Administrator' }}</div>
            </div>
        </div>
    </div>
</header>