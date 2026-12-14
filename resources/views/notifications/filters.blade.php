<div class="flex flex-wrap items-center gap-2 mb-5">
    <form action="{{ route('notifications.index') }}" method="GET" class="flex flex-1 min-w-[180px] gap-1">
        <input type="hidden" name="filter" value="{{ $filter }}">
        <input aria-label="Search notifications" name="search" value="{{ $search }}" maxlength="100" placeholder="Search notifications..." class="w-full min-w-0 px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg">
        <button class="text-teal-primary border border-slate-300 rounded-lg px-2 text-xs bg-white">Search</button>
    </form>
    <div class="flex flex-wrap gap-1.5" aria-label="Filter notifications">
        @php
            $tabs = $isAdmin ? ['all'=>'All', 'unread'=>'Unread', 'alerts'=>'High-risk alerts'] : ['all'=>'All', 'unread'=>'Unread', 'reminders'=>'Reminders', 'results'=>'Screening results', 'alerts'=>'Alerts'];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('notifications.index', ['filter'=>$key, 'search'=>$search]) }}" @if($key === $filter) aria-current="page" @endif class="rounded-full border px-3 py-1.5 text-xs font-medium {{ $key === $filter ? 'bg-teal-primary text-white border-transparent' : 'bg-ice border-slate-300 text-slate-600 hover:bg-white' }}">{{ $label }}</a>
        @endforeach
    </div>
    <form action="{{ route('notifications.markAllRead') }}" method="POST">@csrf @method('PATCH')
        <button @disabled($unread === 0) class="rounded-lg bg-teal-primary text-white px-3 py-2 text-xs font-semibold disabled:opacity-50">✓ Mark all as read</button>
    </form>
</div>
