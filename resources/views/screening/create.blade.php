@extends('layouts.screening_portal')

@section('title', 'M-CHAT-R Questionnaire — ' . $child->full_name)
@section('page_title', 'M-CHAT-R Questionnaire')
@section('page_subtitle', 'Screening for ' . $child->full_name . ' (' . ($child->age_months ?? 24) . ' months)')

@section('content')
@php
    $missingQuestions = session('missing_questions', []);
    $initialAnswered = count($savedAnswers);
@endphp

<!-- 6.2.2.3 Missing Answer Coral Validation Banner -->
@if(!empty($missingQuestions))
    <div id="missingAlertBanner" class="mb-6 bg-rose-50 border-l-4 border-rose-500 rounded-xl p-4 shadow-sm flex items-start justify-between gap-4">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-rose-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <h3 class="text-sm font-bold text-rose-800">Incomplete Screening — Please Answer All 20 Items</h3>
                <p class="text-xs text-rose-700 mt-1">
                    You missed <strong>{{ count($missingQuestions) }}</strong> question(s):
                    <span class="font-semibold">Q{{ implode(', Q', $missingQuestions) }}</span>.
                    Unanswered items are highlighted in coral below.
                </p>
            </div>
        </div>
        <a href="#question-{{ $missingQuestions[0] }}"
           class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 shrink-0">
            Jump to Q{{ $missingQuestions[0] }}
        </a>
    </div>
@endif

<!-- Sticky Progress Bar & Save & Exit Header -->
<div class="bg-white rounded-2xl border border-slate-200/90 p-4 mb-6 shadow-sm sticky top-[73px] z-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-2.5">
        <div class="flex items-center gap-3">
            <a href="{{ route('screening.select') }}" class="text-xs font-medium text-slate-500 hover:text-slate-800">
                &larr; Change Child
            </a>
            <span class="text-slate-300">|</span>
            <span class="text-sm font-bold text-slate-800">
                Progress: <span id="answeredCount" class="text-teal-primary">{{ $initialAnswered }}</span> / 20 answered
            </span>
        </div>

        <button type="button" onclick="saveProgressAndShowModal()"
                class="px-4 py-2 rounded-xl bg-ice hover:bg-slate-200/80 text-teal-primary text-xs font-bold transition flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
            </svg>
            Save &amp; Exit
        </button>
    </div>

    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
        @php $progressPct = ($initialAnswered / 20) * 100; @endphp
        <div id="progressBar"
            class="h-full bg-teal-primary transition-all duration-300 rounded-full"
            style="--w: {{ $progressPct }}%; width: var(--w);"></div>
    </div>
</div>

<!-- 20-Item Questionnaire Form -->
<form id="mchatForm" method="POST" action="{{ route('screening.store', $child->id_val) }}" class="space-y-4">
    @csrf

    @foreach($questions as $q)
        @php
            $qid = $q->question_id;
            $qOrder = $q->question_order;
            $currentVal = old("answers.{$qid}", $savedAnswers[$qid] ?? null);
            $isMissing = in_array($qOrder, $missingQuestions);
        @endphp

        <div id="question-{{ $qOrder }}"
             class="question-card rounded-2xl p-6 transition border {{ $isMissing ? 'bg-rose-50/60 border-rose-400 ring-2 ring-rose-200' : 'bg-white border-slate-200/90 shadow-sm' }}">
            <div class="flex items-start gap-4">
                <span class="w-8 h-8 rounded-xl {{ $isMissing ? 'bg-rose-600 text-white' : 'bg-ice text-teal-primary' }} font-bold text-sm flex items-center justify-center shrink-0 mt-0.5">
                    {{ $qOrder }}
                </span>

                <div class="flex-1">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-sm sm:text-base font-medium text-slate-800 leading-relaxed">
                            {{ $q->question_text }}
                        </p>
                        @if($isMissing)
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-rose-100 text-rose-700 shrink-0">
                                Required
                            </span>
                        @endif
                    </div>

                    <!-- Touch-Friendly YES / NO Radio Cards -->
                    <div class="mt-4 grid grid-cols-2 gap-3 max-w-sm">
                        <!-- YES Option -->
                        <label class="cursor-pointer">
                            <input type="radio"
                                name="answers[{{ $qid }}]"
                                value="yes"
                                class="peer sr-only answer-radio"
                                {{ $currentVal === 'yes' ? 'checked' : '' }}>
                            <div class="py-2.5 px-4 rounded-xl border border-slate-200 text-center text-sm font-semibold text-slate-700
                                        peer-checked:bg-[#2B7A96] peer-checked:text-white peer-checked:border-[#2B7A96]
                                        hover:bg-slate-50 transition">
                                YES
                            </div>
                        </label>

                        <!-- NO Option -->
                        <label class="cursor-pointer">
                            <input type="radio"
                                name="answers[{{ $qid }}]"
                                value="no"
                                class="peer sr-only answer-radio"
                                {{ $currentVal === 'no' ? 'checked' : '' }}>
                            <div class="py-2.5 px-4 rounded-xl border border-slate-200 text-center text-sm font-semibold text-slate-700
                                        peer-checked:bg-[#2B7A96] peer-checked:text-white peer-checked:border-[#2B7A96]
                                        hover:bg-slate-50 transition">
                                NO
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Bottom Submit Bar -->
    <div class="bg-ice rounded-2xl p-6 border border-slate-200/80 flex flex-wrap items-center justify-between gap-4 mt-8">
        <div>
            <div class="font-bold text-slate-800 text-sm">Ready to view your child's M-CHAT-R result?</div>
            <div class="text-xs text-slate-500 mt-0.5">Ensure all 20 items are answered before submitting.</div>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" onclick="saveProgressAndShowModal()"
                    class="px-5 py-3 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition">
                Save Progress
            </button>
            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-teal-primary text-white text-sm font-bold shadow-sm transition">
                Submit Screening
            </button>
        </div>
    </div>
</form>

<!-- 6.2.2.4 Save Progress Confirmation Modal -->
<div id="saveModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        <div class="w-12 h-12 rounded-2xl bg-ice text-teal-primary flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 class="text-lg font-bold text-slate-800 text-center">Screening Progress Saved</h3>
        <p class="text-sm text-slate-600 text-center mt-2">
            Your answers (<span id="modalSavedCount" class="font-semibold text-teal-primary">{{ $initialAnswered }}</span> of 20) for
            <strong>{{ $child->full_name }}</strong> have been safely saved. You can resume anytime.
        </p>

        <div class="mt-6 flex flex-col sm:flex-row gap-3">
            <button type="button" onclick="closeSaveModal()"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold transition">
                Continue Screening
            </button>
            <a href="{{ route('screening.select') }}"
               class="flex-1 text-center px-4 py-2.5 rounded-xl bg-teal-primary text-white text-sm font-semibold shadow-sm transition">
                Exit to Child List
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const radios = document.querySelectorAll('.answer-radio');
    const answeredCountEl = document.getElementById('answeredCount');
    const modalSavedCountEl = document.getElementById('modalSavedCount');
    const progressBarEl = document.getElementById('progressBar');

    function updateProgress() {
        const checkedNames = new Set();
        document.querySelectorAll('.answer-radio:checked').forEach(r => checkedNames.add(r.name));
        const count = checkedNames.size;
        answeredCountEl.textContent = count;
        modalSavedCountEl.textContent = count;
        progressBarEl.style.width = ((count / 20) * 100) + '%';
    }

    radios.forEach(radio => {
        radio.addEventListener('change', function () {
            updateProgress();
            const card = this.closest('.question-card');
            if (card) {
                card.classList.remove('bg-rose-50/60', 'border-rose-400', 'ring-2', 'ring-rose-200');
                card.classList.add('bg-white', 'border-slate-200/90');
            }
        });
    });

    function saveProgressAndShowModal() {
        const form = document.getElementById('mchatForm');
        const formData = new FormData(form);

        fetch("{{ route('screening.save_draft', $child->id_val) }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        }).finally(() => {
            updateProgress();
            const modal = document.getElementById('saveModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    }

    function closeSaveModal() {
        const modal = document.getElementById('saveModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush