@extends('communication.child.layout')

@section('title', 'Who is using the board?')

@section('content')
<div class="max-w-4xl mx-auto p-8">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-slate-800">Who is talking today?</h1>
        <a href="{{ route('communication.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800">Parent area</a>
    </div>

    @if ($children->isEmpty())
        <div class="mt-10 bg-white rounded-3xl shadow p-10 text-center">
            <p class="text-xl font-bold text-slate-700">No communication board yet</p>
            <p class="text-slate-500 mt-2">A parent needs to enable a board first.</p>
            <a href="{{ route('communication.index') }}" class="inline-block mt-6 bg-teal-primary text-white font-bold px-6 py-3 rounded-2xl">Set up a board</a>
        </div>
    @else
        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach ($children as $child)
                <a href="{{ route('communication.child.board', $child->child_id) }}" class="card bg-white rounded-3xl shadow-lg p-8 flex items-center gap-5 hover:shadow-xl">
                    <div class="w-20 h-20 rounded-full bg-amber-200 text-4xl font-extrabold text-amber-800 flex items-center justify-center">{{ mb_substr($child->c_name, 0, 1) }}</div>
                    <div class="text-2xl font-extrabold text-slate-800">{{ $child->c_name }}</div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
