
@extends('layouts.screening_portal')

@section('title', 'Send Recommendation')
@section('page_title', 'Send Follow-up Recommendation')
@section('page_subtitle', 'Notify a parent about recommended next steps for their child.')

@section('content')

@includeIf('notifications.dashboard')

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">

    <h2 class="font-bold mb-2">New Notification</h2>

    <p class="text-sm text-slate-500 mb-5">
        Search for an assigned child with a Medium or High Risk 
        screening result and send a follow-up recommendation.
    </p>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 rounded-lg p-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('status'))
        <div class="bg-green-50 text-green-700 rounded-lg p-3 mb-4">
            {{ session('status') }}
        </div>
    @endif

    @if($assessments->isEmpty())

        <p class="text-sm text-slate-600">
            There are no eligible assigned screening results yet.
        </p>

    @else

        <form action="{{ route('notifications.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            {{-- Search Parent / Child --}}
            <div>

                <label for="child_search"
                       class="block text-sm font-semibold mb-2">
                    Search Parent / Child
                </label>

                <input type="search"
                       id="child_search"
                       autocomplete="off"
                       placeholder="Search child name, parent name or risk level..."
                       class="w-full border border-slate-300 rounded-lg p-3 text-sm">

                <div id="child_results"
                     class="mt-2 space-y-2 max-h-60 overflow-y-auto">

                    @foreach($assessments as $assessment)

                        <label
                            class="child-result hidden block border border-slate-200 rounded-lg p-3 cursor-pointer hover:bg-slate-50"
                            data-search="{{ $assessment->c_name }} {{ $assessment->u_name }} {{ $assessment->risk_level }}">

                            <input type="radio"
                                   name="assessment_id"
                                   value="{{ $assessment->assessment_id }}"
                                   data-risk="{{ $assessment->risk_level }}"
                                   @checked(old('assessment_id') == $assessment->assessment_id)
                                   required>

                            <span class="font-semibold text-sm">
                                {{ $assessment->c_name }}
                            </span>

                            <span class="block ml-5 text-xs text-slate-500">
                                Parent: {{ $assessment->u_name }}
                            </span>

                            <span class="block ml-5 mt-1 text-xs font-semibold
                                {{ strtolower($assessment->risk_level) === 'high risk'
                                    ? 'text-red-600'
                                    : 'text-orange-600' }}">
                                {{ $assessment->risk_level }}
                            </span>

                        </label>

                    @endforeach

                </div>

                <p id="no_results"
                   class="hidden mt-2 text-sm text-slate-500">
                    No matching children found.
                </p>

                @error('assessment_id')
                    <p class="text-red-700 text-sm">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Recommendation Message --}}
            <div>

                <div class="flex justify-between items-center mb-2">

                    <label for="message"
                           class="text-sm font-semibold">
                        Recommended Next Steps
                    </label>

                    <button type="button"
                            id="default_message"
                            class="text-sm text-teal-primary font-semibold">
                        Use Default Message
                    </button>

                </div>

                <textarea id="message"
                          name="message"
                          rows="7"
                          maxlength="2000"
                          required
                          class="w-full border border-slate-300 rounded-lg p-3 text-sm"
                          placeholder="Select a child to generate a recommendation...">{{ old('message') }}</textarea>

                @error('message')
                    <p class="text-red-700 text-sm">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Send Notification --}}
            <button type="submit"
                    id="send_recommendation"
                    disabled
                    class="bg-teal-primary rounded-lg px-4 py-2 text-white text-sm font-semibold disabled:opacity-50 disabled:cursor-not-allowed">
                Send Notification
            </button>

        </form>

    @endif

    <a class="inline-block mt-5 text-sm text-teal-primary"
       href="{{ route('notifications.index') }}">
        ← Back to Notifications
    </a>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('child_search');

    if (!search) return;

    const results = document.querySelectorAll('.child-result');
    const noResults = document.getElementById('no_results');
    const message = document.getElementById('message');
    const defaultButton = document.getElementById('default_message');
    const sendButton = document.getElementById('send_recommendation');


    // Get selected child
    function selectedChild() {

        return document.querySelector(
            'input[name="assessment_id"]:checked'
        );

    }


    // Search and filter children
    function filterChildren() {

        const keyword = search.value.trim().toLowerCase();

        let matches = 0;

        results.forEach(function (result) {

            const text = result.dataset.search.toLowerCase();
            const radio = result.querySelector('input');

            const matched =
                keyword !== '' && text.includes(keyword);

            if (radio.checked && keyword !== '' && !matched) {

                radio.checked = false;
                message.value = '';

            }

            result.classList.toggle(
                'hidden',
                !(matched || radio.checked)
            );

            if (matched) {
                matches++;
            }

        });

        noResults.classList.toggle(
            'hidden',
            keyword === '' || matches > 0
        );

        sendButton.disabled = !selectedChild();

    }


    // Generate default recommendation based on risk level
    function generateMessage() {

        const selected = selectedChild();

        if (!selected) return;

        const risk = selected.dataset.risk.toLowerCase();


        // High Risk Recommendation
        if (risk.includes('high')) {

            message.value =
                "Dear Parent,\n\n" +
                "Based on your child's recent screening assessment, " +
                "the result indicates a HIGH RISK level.\n\n" +
                "We recommend consulting a qualified healthcare " +
                "professional for further developmental assessment " +
                "and early intervention support.\n\n" +
                "Please note that this screening result is not " +
                "a medical diagnosis.\n\n" +
                "Thank you.\n" +
                "AWARE NGO Support Team";

        }


        // Medium Risk Recommendation
        else if (risk.includes('medium')) {

            message.value =
                "Dear Parent,\n\n" +
                "Based on your child's recent screening assessment, " +
                "the result indicates a MEDIUM RISK level.\n\n" +
                "We recommend arranging an M-CHAT-R follow-up " +
                "interview with a qualified healthcare professional " +
                "for further evaluation.\n\n" +
                "Please note that this screening result is not " +
                "a medical diagnosis.\n\n" +
                "Thank you.\n" +
                "AWARE NGO Support Team";

        }

    }


    // Search when user types
    search.addEventListener('input', filterChildren);


    // Generate recommendation when child is selected
    results.forEach(function (result) {

        result.querySelector('input')
            .addEventListener('change', function () {

                generateMessage();
                filterChildren();

            });

    });


    // Restore default recommendation
    defaultButton.addEventListener('click', generateMessage);


    // Initial page setup
    filterChildren();

    if (selectedChild() && !message.value.trim()) {

        generateMessage();

    }

});

</script>

@endpush
