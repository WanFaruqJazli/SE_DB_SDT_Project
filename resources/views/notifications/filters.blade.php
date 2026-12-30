<form method="GET" action="{{ route('notifications.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-5">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-500 mb-1">Search Notifications</label>
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Search message or keyword..."
                   class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:border-teal-primary">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1">Status</label>
            <select name="status" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700">
                <option value="">All Statuses</option>
                <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread</option>
                <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1">Time Period</label>
            <select name="period" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700">
                <option value="all" {{ request('period', 'all') === 'all' ? 'selected' : '' }}>All Time</option>
                <option value="this_month" {{ request('period') === 'this_month' ? 'selected' : '' }}>This Month</option>
                <option value="last_month" {{ request('period') === 'last_month' ? 'selected' : '' }}>Last Month</option>
                <option value="last_3_months" {{ request('period') === 'last_3_months' ? 'selected' : '' }}>Last 3 Months</option>
                <option value="this_year" {{ request('period') === 'this_year' ? 'selected' : '' }}>This Year</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="flex-1 py-2 px-4 rounded-xl bg-teal-primary text-white text-sm font-semibold transition">
                Search
            </button>
            <a href="{{ route('notifications.index') }}"
               class="py-2 px-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
                Reset
            </a>
        </div>
    </div>
</form>