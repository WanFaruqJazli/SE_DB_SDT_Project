@extends('layouts.aware_parent')

@section('title', 'Communication Boards')
@section('page_title', 'Communication Boards')
@section('page_subtitle', 'Set up a picture board with voice output for each of your children')

@section('content')
@if ($children->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-10 text-center">
        <p class="font-semibold text-slate-700">You have not registered any children yet.</p>
        <p class="text-sm text-slate-500 mt-1">Register a child profile first, then come back to create a communication board.</p>
        @if (Route::has('children.create'))
            <a href="{{ route('children.create') }}" class="inline-block mt-4 bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-5 py-2 rounded-lg">Register a child</a>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach ($children as $child)
            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-semibold text-slate-800 text-lg">{{ $child->c_name }}</h2>
                        <p class="text-xs text-slate-500">{{ $child->gender }} · born {{ \Carbon\Carbon::parse($child->date_of_birth)->format('d M Y') }}</p>
                    </div>
                    @if ($child->board)
                        <span class="text-[11px] font-bold uppercase tracking-wide text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-md px-2 py-1">Enabled</span>
                    @else
                        <span class="text-[11px] font-bold uppercase tracking-wide text-slate-500 bg-slate-100 border border-slate-200 rounded-md px-2 py-1">Not enabled</span>
                    @endif
                </div>

                @if ($child->board)
                    <dl class="mt-5 grid grid-cols-3 gap-3 text-sm">
                        <div class="col-span-3"><dt class="text-xs text-slate-500">Board</dt><dd class="font-medium">{{ $child->board->board_name }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Icons</dt><dd class="font-semibold">{{ $child->board->icons_count }}</dd></div>
                        <div class="col-span-2"><dt class="text-xs text-slate-500">Last updated</dt><dd>{{ $child->board->last_updated?->format('d M Y, h:i A') ?? '—' }}</dd></div>
                    </dl>
                    <div class="mt-auto pt-5 flex gap-3">
                        <a href="{{ route('communication.boards.show', $child->board->board_id) }}" class="flex-1 text-center bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-4 py-2.5 rounded-lg">Manage board</a>
                        <a href="{{ route('communication.child.board', $child->child_id) }}" class="flex-1 text-center border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold px-4 py-2.5 rounded-lg">Open child mode</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('communication.boards.store', $child->child_id) }}" class="mt-5 space-y-3">
                        @csrf
                        <label for="board_name_{{ $child->child_id }}" class="block text-xs font-semibold text-slate-600">Board name (optional)</label>
                        <input id="board_name_{{ $child->child_id }}" name="board_name" maxlength="100" placeholder="{{ $child->c_name }}'s Daily Board"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <button class="w-full bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-4 py-2.5 rounded-lg">Enable Communication Assistance</button>
                        <p class="text-xs text-slate-500">A board with {{ count(\App\Services\CommunicationAssistanceService::DEFAULT_ICONS) }} default picture cards is created. You can add your own cards afterwards.</p>
                    </form>
                @endif
            </section>
        @endforeach
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm mt-6">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-800">Recently updated boards</h2>
            <p class="text-xs text-slate-500">Boards changed in the past 30 days</p>
        </div>
        @if ($recentBoards->isEmpty())
            <p class="px-6 py-6 text-sm text-slate-500">No boards were updated in the past 30 days.</p>
        @else
            <ul class="divide-y divide-slate-100 text-sm">
                @foreach ($recentBoards as $b)
                    <li class="px-6 py-3 flex justify-between">
                        <a href="{{ route('communication.boards.show', $b->board_id) }}" class="font-medium text-slate-800 hover:text-teal-primary">{{ $b->board_name }} <span class="text-slate-500 font-normal">· {{ $b->c_name }}</span></a>
                        <span class="text-slate-500">{{ $b->last_updated?->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endif
@endsection
