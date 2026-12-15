@if (session('toast_alert'))
    @php $toast = session('toast_alert'); @endphp
    <div id="aware-toast-popup"
         class="mb-6 rounded-2xl border p-4 shadow-md flex items-start justify-between gap-4 {{ ($toast['type'] ?? '') === 'high' ? 'bg-rose-50 border-rose-200 text-rose-900' : 'bg-teal-50 border-teal-200 text-slate-800' }}">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl font-bold {{ ($toast['type'] ?? '') === 'high' ? 'bg-rose-600 text-white' : 'bg-teal-primary text-white' }}">
                !
            </span>
            <div>
                <p class="text-sm font-bold">{{ $toast['title'] ?? 'Notification' }}</p>
                <p class="text-xs mt-0.5 leading-relaxed">{{ $toast['message'] ?? '' }}</p>
                <a href="{{ $notificationsUrl }}" class="inline-block mt-2 text-xs font-semibold underline">
                    Open Notification Dashboard →
                </a>
            </div>
        </div>
        <button type="button"
                onclick="document.getElementById('aware-toast-popup').remove()"
                class="text-xs font-bold opacity-60 hover:opacity-100 px-2 py-1"
                aria-label="Dismiss notification">
            ✕
        </button>
    </div>
@endif