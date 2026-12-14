@extends('communication.child.layout')

@section('title', $board->board_name)

@section('content')
<div class="min-h-screen flex flex-col">
    <header class="sticky top-0 z-20 bg-white/95 backdrop-blur shadow-sm">
        <div class="max-w-6xl mx-auto px-5 py-4 flex items-center gap-4">
            <a href="{{ route('communication.child') }}" class="shrink-0 w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-2xl" aria-label="Back">←</a>
            <div id="sentence" class="flex-1 min-h-[3.5rem] rounded-2xl bg-amber-50 border-2 border-amber-200 px-5 flex items-center text-2xl font-extrabold text-slate-800" aria-live="assertive">
                <span class="text-slate-400 font-bold text-xl">{{ $child->c_name }}, tap a picture 👇</span>
            </div>
            <button type="button" id="repeat" class="shrink-0 w-14 h-14 rounded-2xl bg-teal-primary text-white text-2xl disabled:opacity-40" aria-label="Say it again" disabled>🔊</button>
        </div>
        <p id="tts-warning" class="hidden max-w-6xl mx-auto px-5 pb-2 text-sm font-bold text-amber-700">Voice is not available on this device. The words will appear in the yellow box.</p>

        <nav class="max-w-6xl mx-auto px-5 pb-4 flex gap-3 overflow-x-auto" aria-label="Categories">
            <a href="{{ route('communication.child.board', $child->child_id) }}"
               class="shrink-0 px-5 py-3 rounded-2xl text-lg font-extrabold {{ ! $category ? 'bg-teal-primary text-white' : 'bg-slate-100 text-slate-700' }}">All</a>
            @foreach ($categories as $cat)
                <a href="{{ route('communication.child.board', [$child->child_id, 'category' => $cat]) }}"
                   class="shrink-0 px-5 py-3 rounded-2xl text-lg font-extrabold {{ $category === $cat ? 'bg-teal-primary text-white' : 'bg-slate-100 text-slate-700' }}">{{ $cat }}</a>
            @endforeach
        </nav>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto p-5">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach ($icons as $icon)
                <button type="button" class="card icon-card bg-white rounded-3xl shadow-md p-4 flex flex-col items-center focus:outline-none focus-visible:ring-4 focus-visible:ring-sky-300"
                        data-icon-id="{{ $icon->icon_id }}"
                        data-label="{{ $icon->icon_label }}"
                        data-speak-url="{{ route('communication.child.speak', $icon->icon_id) }}"
                        aria-label="{{ $icon->icon_label }}">
                    <img src="{{ $icon->imageUrl() }}" alt="" class="w-full aspect-square object-cover rounded-2xl pointer-events-none" draggable="false">
                    <span class="mt-3 text-2xl font-extrabold text-slate-800">{{ $icon->icon_label }}</span>
                </button>
            @endforeach
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const sentence = document.getElementById('sentence');
    const repeatBtn = document.getElementById('repeat');
    const ttsSupported = 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;
    const cache = {};
    let lastText = '';

    if (!ttsSupported) {
        document.getElementById('tts-warning').classList.remove('hidden');
    }

    function show(text) {
        sentence.textContent = text;
    }

    function speak(text) {
        lastText = text;
        repeatBtn.disabled = false;
        show(text);
        if (!ttsSupported) return;
        try {
            window.speechSynthesis.cancel();
            const u = new SpeechSynthesisUtterance(text);
            u.rate = 0.9;
            u.pitch = 1.05;
            window.speechSynthesis.speak(u);
        } catch (e) {
            document.getElementById('tts-warning').classList.remove('hidden');
        }
    }

    async function audioTextFor(card) {
        const id = card.dataset.iconId;
        if (cache[id]) return cache[id];
        const res = await fetch(card.dataset.speakUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
        if (!res.ok) throw new Error('lookup failed');
        const data = await res.json();
        cache[id] = data.audio_text || card.dataset.label;
        return cache[id];
    }

    document.querySelectorAll('.icon-card').forEach(function (card) {
        card.addEventListener('click', async function () {
            document.querySelectorAll('.icon-card.is-speaking').forEach(c => c.classList.remove('is-speaking'));
            card.classList.add('is-speaking');
            setTimeout(() => card.classList.remove('is-speaking'), 900);
            try {
                speak(await audioTextFor(card));
            } catch (e) {
                speak(card.dataset.label);
            }
        });
    });

    repeatBtn.addEventListener('click', function () { if (lastText) speak(lastText); });
})();
</script>
@endpush
