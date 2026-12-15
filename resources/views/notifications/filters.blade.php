<div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
        @foreach (['all' => 'All', 'unread' => 'Unread', 'reminder' => 'Reminders', 'screening_result' => 'Results', 'alert' => 'Alerts'] as $key => $label)
            <a href="{{ route('notifications.index', ['filter' => $key, 'q' => $search ?? '']) }}"
               class="px-3.5 py-2 rounded-xl transition {{ ($filter ?? 'all') === $key ? 'bg-teal-primary text-white shadow-sm' : 'bg-ice/60 text-slate-700 hover:bg-ice' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('notifications.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="filter" value="{{ $filter ?? 'all' }}">
            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search notifications..."
                   class="border border-slate-200 rounded-xl px-3 py-1.5 text-xs focus:outline-none focus:border-teal-primary">
            <button type="submit" class="px-3 py-1.5 rounded-xl bg-ice text-slate-700 text-xs font-semibold hover:bg-slate-200">
                Search
            </button>
        </form>

        @if (($counts['unread'] ?? 0) > 0)
            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-teal-primary hover:bg-ice">
                    Mark all read
                </button>
            </form>
        @endif

        @if ($isAdmin ?? false)
            <a href="{{ route('notifications.create') }}"
               class="px-3.5 py-1.5 rounded-xl bg-teal-primary text-white text-xs font-semibold shadow-sm">
                + Send Follow-up
            </a>
        @endif
    </div>
</div>