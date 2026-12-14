<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
    @foreach([['All notifications', $total, 'bell', 'all'], ['Unread', $unread, 'mail', 'unread'], ($isAdmin ? ['High-risk alerts', $highRisk, 'alert', 'alerts'] : ['Assessment reminders', $reminders, 'calendar', 'reminders'])] as [$label, $count, $icon, $tab])
        <a href="{{ route('notifications.index', ['filter' => $tab]) }}" class="flex items-center gap-4 bg-white border border-slate-200 rounded-xl p-4 shadow-sm hover:border-teal-600">
            <span class="flex-shrink-0 p-3 rounded-lg {{ $icon === 'alert' ? 'bg-red-50 text-red-600' : 'bg-ice text-teal-primary' }}">@include('notifications.icon', ['icon' => $icon])</span>
            <span><span class="block text-xs font-semibold text-slate-600">{{ $label }}</span><span class="text-2xl font-bold text-slate-800">{{ $count }}</span></span>
        </a>
    @endforeach
</div>
@if(session('success'))
    <p role="status" class="mb-4 text-sm bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 rounded-lg">{{ session('success') }}</p>
@endif
@if($isAdmin)
    <div class="mb-4 flex flex-wrap justify-end gap-2">
        <a href="{{ route('notifications.report') }}" class="rounded-lg px-4 py-2 border border-slate-300 bg-white text-teal-primary text-sm font-semibold">Report Dashboard →</a>
        <a href="{{ route('notifications.create') }}" class="rounded-lg px-4 py-2 bg-teal-primary text-white text-sm font-semibold">+ Send recommendation</a>
    </div>
@endif
