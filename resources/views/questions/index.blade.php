@extends('layouts.aware_admin')

@section('title', 'M-CHAT-R Questions')
@section('page_title', 'M-CHAT-R Questions')
@section('page_subtitle', 'Manage screening questions and expected typical responses')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-sm font-bold text-slate-800">Questionnaire Bank ({{ $questions->count() }} Items)</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Items where expected answer is <strong>NO</strong> are reverse-scored (+1 risk point if parent answers YES).
            </p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                    <th class="px-6 py-3 w-16">#</th>
                    <th class="px-6 py-3">Question Text</th>
                    <th class="px-6 py-3 w-36">Expected Answer</th>
                    <th class="px-6 py-3 w-48">Last Updated</th>
                    <th class="px-6 py-3 w-28 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($questions as $q)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4 font-bold text-slate-700">{{ $q->question_order }}</td>
                        <td class="px-6 py-4 text-slate-800">{{ $q->question_text }}</td>
                        <td class="px-6 py-4">
                            @if ($q->expected_answer === 'no')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    NO (Reverse)
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    YES
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500">
                            @if ($q->last_updated)
                                <div>{{ $q->last_updated->format('d M Y, h:i A') }}</div>
                                <div class="text-slate-400">by {{ $q->updated_by ?? 'Admin' }}</div>
                            @else
                                <span class="text-slate-400">Default seeded</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('questions.edit', $q->question_id) }}"
                               class="inline-block px-3.5 py-1.5 rounded-lg bg-teal-primary text-white text-xs font-semibold transition">
                                Edit
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection