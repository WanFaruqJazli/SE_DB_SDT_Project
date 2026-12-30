<form method="GET" action="{{ url()->current() }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-6 no-print">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1">Time Period</label>
            <select name="period" id="report-period"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:outline-none focus:border-teal-primary">
                <option value="all" {{ request('period', 'all') === 'all' ? 'selected' : '' }}>All Time</option>
                <option value="this_month" {{ request('period') === 'this_month' ? 'selected' : '' }}>This Month</option>
                <option value="last_month" {{ request('period') === 'last_month' ? 'selected' : '' }}>Last Month</option>
                <option value="last_3_months" {{ request('period') === 'last_3_months' ? 'selected' : '' }}>Last 3 Months</option>
                <option value="this_year" {{ request('period') === 'this_year' ? 'selected' : '' }}>This Year</option>
                <option value="custom" {{ request('period') === 'custom' ? 'selected' : '' }}>Custom Range</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1">From Date</label>
            <input type="date" name="from" value="{{ request('from') }}"
                   class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 mb-1">To Date</label>
            <input type="date" name="to" value="{{ request('to') }}"
                   class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700">
        </div>

        <div>
            <button type="submit"
                    class="w-full py-2 px-4 rounded-xl bg-teal-primary text-white text-sm font-semibold transition">
                Apply Filter
            </button>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('reports.export.csv', [
                'type' => $exportType ?? 'all_screenings',
                'period' => request('period', 'all'),
                'from' => request('from'),
                'to' => request('to'),
            ]) }}"
               class="flex-1 text-center py-2 px-3 rounded-xl border border-teal-primary text-teal-primary hover:bg-ice text-sm font-semibold transition">
                Export CSV
            </a>
        </div>
    </div>
</form>