<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
        <div class="text-xs text-slate-500">Total</div>
        <div class="text-2xl font-bold text-slate-800 mt-1">{{ $counts['all'] ?? 0 }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
        <div class="text-xs text-slate-500">Unread</div>
        <div class="text-2xl font-bold text-teal-primary mt-1">{{ $counts['unread'] ?? 0 }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
        <div class="text-xs text-slate-500">Reminders</div>
        <div class="text-2xl font-bold text-slate-800 mt-1">{{ $counts['reminders'] ?? 0 }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm">
        <div class="text-xs text-slate-500">Alerts</div>
        <div class="text-2xl font-bold text-rose-600 mt-1">{{ $counts['alerts'] ?? 0 }}</div>
    </div>
</div>