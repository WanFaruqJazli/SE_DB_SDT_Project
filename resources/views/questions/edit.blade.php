@extends('layouts.aware_admin')

@section('title', 'Edit Question #' . $question->question_order)
@section('page_title', 'Edit M-CHAT-R Question')
@section('page_subtitle', 'Update question wording, sequence order, or expected typical answer')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <form action="{{ route('questions.update', $question->question_id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Question Order</label>
                <input type="number"
                       name="question_order"
                       min="1"
                       max="100"
                       value="{{ old('question_order', $question->question_order) }}"
                       class="w-32 rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:border-teal-primary"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Question Text</label>
                <textarea name="question_text"
                          rows="4"
                          class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-primary"
                          required>{{ old('question_text', $question->question_text) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Expected Typical Answer</label>
                <select name="expected_answer"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-primary"
                        required>
                    <option value="yes" {{ old('expected_answer', $question->expected_answer) === 'yes' ? 'selected' : '' }}>
                        YES (Typical — Answering NO adds +1 risk point)
                    </option>
                    <option value="no" {{ old('expected_answer', $question->expected_answer) === 'no' ? 'selected' : '' }}>
                        NO (Reverse-scored — Answering YES adds +1 risk point)
                    </option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-teal-primary text-white text-sm font-semibold shadow-sm transition">
                    Save Changes
                </button>
                <a href="{{ route('questions.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection