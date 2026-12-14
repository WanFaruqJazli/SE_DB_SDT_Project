<form method="GET" action="{{ $action }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-wrap items-end gap-4 no-print">
    <div>
        <label for="start_date" class="block text-xs font-semibold text-slate-600 mb-1">Start Date</label>
        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $start) }}" max="{{ now()->toDateString() }}"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
    </div>
    <div>
        <label for="end_date" class="block text-xs font-semibold text-slate-600 mb-1">End Date</label>
        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $end) }}"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
    </div>
    <button type="submit" class="bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-5 py-2 rounded-lg shadow-sm">Apply Filter</button>
    @if ($start || $end)
        <a href="{{ $action }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 py-2">Clear</a>
    @endif
    <p class="w-full text-xs text-slate-500">
        @if ($start || $end)
            Showing completed screenings from <strong>{{ $start ? \Carbon\Carbon::parse($start)->format('d M Y') : 'the beginning' }}</strong>
            to <strong>{{ $end ? \Carbon\Carbon::parse($end)->format('d M Y') : 'today' }}</strong>.
        @else
            Showing all completed screenings. Choose dates to narrow the period.
        @endif
    </p>
</form>
