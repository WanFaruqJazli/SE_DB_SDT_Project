@extends('layouts.aware_parent')

@section('title', $board->board_name)
@section('page_title', $board->board_name)
@section('page_subtitle', 'Communication board for '.$board->child->c_name)

@section('content')
<a href="{{ route('communication.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">← All boards</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-4">
    <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ route('communication.boards.update', $board->board_id) }}" class="flex flex-wrap items-end gap-3">
            @csrf
            @method('PATCH')
            <div class="flex-1 min-w-[14rem]">
                <label for="board_name" class="block text-xs font-semibold text-slate-600 mb-1">Board name</label>
                <input id="board_name" name="board_name" value="{{ old('board_name', $board->board_name) }}" required maxlength="100"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button class="bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-5 py-2 rounded-lg">Save name</button>
        </form>
        <dl class="grid grid-cols-3 gap-4 mt-6 text-sm">
            <div><dt class="text-xs text-slate-500">Child</dt><dd class="font-medium">{{ $board->child->c_name }}</dd></div>
            <div><dt class="text-xs text-slate-500">Total icons</dt><dd class="font-semibold" data-testid="icon-count">{{ $iconCount }}</dd></div>
            <div><dt class="text-xs text-slate-500">Last updated</dt><dd>{{ $board->last_updated?->format('d M Y, h:i A') }}</dd></div>
        </dl>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 text-sm">Custom icons by category</h2>
        @if ($customByCategory->isEmpty())
            <p class="text-sm text-slate-500 mt-2">No custom icons yet.</p>
        @else
            <ul class="mt-3 space-y-1.5 text-sm">
                @foreach ($customByCategory as $cat => $total)
                    <li class="flex justify-between"><span>{{ $cat }}</span><span class="font-semibold">{{ $total }}</span></li>
                @endforeach
            </ul>
        @endif
        <div class="flex gap-2 mt-5">
            <a href="{{ route('communication.icons.create', $board->board_id) }}" class="flex-1 text-center bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-3 py-2 rounded-lg">+ Add icon</a>
            <a href="{{ route('communication.child.board', $board->child_id) }}" class="flex-1 text-center border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold px-3 py-2 rounded-lg">Child mode</a>
        </div>
    </section>
</div>

<section class="mt-6">
    <div class="flex flex-wrap gap-2 mb-4" aria-label="Filter by category">
        <a href="{{ route('communication.boards.show', $board->board_id) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium border {{ ! $category ? 'bg-teal-primary text-white border-transparent' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">All</a>
        @foreach ($categories as $cat)
            <a href="{{ route('communication.boards.show', [$board->board_id, 'category' => $cat]) }}"
               class="px-3 py-1.5 rounded-full text-sm font-medium border {{ $category === $cat ? 'bg-teal-primary text-white border-transparent' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">{{ $cat }}</a>
        @endforeach
    </div>

    @if ($icons->isEmpty())
        <p class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">No icons in this category.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach ($icons as $icon)
                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-3 flex flex-col">
                    <img src="{{ $icon->imageUrl() }}" alt="{{ $icon->icon_label }}" class="w-full aspect-square object-cover rounded-xl bg-slate-50">
                    <div class="mt-2 flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-semibold text-slate-800 truncate">{{ $icon->icon_label }}</div>
                            <div class="text-xs text-slate-500">{{ $icon->category }}</div>
                        </div>
                        <span class="shrink-0 text-[10px] font-bold uppercase rounded px-1.5 py-0.5 {{ $icon->is_custom ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-500' }}">{{ $icon->is_custom ? 'Custom' : 'Default' }}</span>
                    </div>
                    @if ($icon->is_custom)
                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('communication.icons.edit', $icon->icon_id) }}" class="flex-1 text-center text-xs font-semibold border border-slate-300 rounded-lg py-1.5 hover:bg-slate-50">Edit</a>
                            <form method="POST" action="{{ route('communication.icons.destroy', $icon->icon_id) }}" class="flex-1"
                                  onsubmit="return confirm(@js('Delete the icon "'.$icon->icon_label.'"? This cannot be undone.'));">
                                @csrf
                                @method('DELETE')
                                <button class="w-full text-xs font-semibold text-rose-700 border border-rose-200 rounded-lg py-1.5 hover:bg-rose-50">Delete</button>
                            </form>
                        </div>
                    @else
                        <p class="mt-3 text-[11px] text-slate-400 text-center">Default icon – cannot be changed</p>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
