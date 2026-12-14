@extends('layouts.aware_parent')

@php $editing = (bool) $icon; @endphp

@section('title', $editing ? 'Edit Icon' : 'Add Icon')
@section('page_title', $editing ? 'Edit Custom Icon' : 'Add Custom Icon')
@section('page_subtitle', $board->board_name)

@section('content')
<a href="{{ route('communication.boards.show', $board->board_id) }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">← Back to board</a>

<form method="POST" enctype="multipart/form-data"
      action="{{ $editing ? route('communication.icons.update', $icon->icon_id) : route('communication.icons.store', $board->board_id) }}"
      class="mt-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="md:col-span-1">
        <span class="block text-xs font-semibold text-slate-600 mb-2">Picture</span>
        <img id="preview" src="{{ $editing ? $icon->imageUrl() : '' }}" alt="" class="w-full aspect-square object-cover rounded-xl bg-slate-100 border border-slate-200 {{ $editing ? '' : 'hidden' }}">
        <div id="preview-empty" class="w-full aspect-square rounded-xl bg-slate-50 border-2 border-dashed border-slate-300 flex items-center justify-center text-xs text-slate-400 {{ $editing ? 'hidden' : '' }}">No picture yet</div>
        <label for="image" class="block text-xs font-semibold text-slate-600 mt-4 mb-1">{{ $editing ? 'Replace picture (optional)' : 'Upload picture' }}</label>
        <input type="file" id="image" name="image" accept="image/png,image/jpeg" {{ $editing ? '' : 'required' }} class="block w-full text-sm">
        <p class="text-xs text-slate-500 mt-1">JPG or PNG, up to 2 MB.</p>
    </div>

    <div class="md:col-span-2 space-y-4">
        <div>
            <label for="icon_label" class="block text-xs font-semibold text-slate-600 mb-1">Icon label</label>
            <input id="icon_label" name="icon_label" value="{{ old('icon_label', $icon?->icon_label) }}" required maxlength="50" placeholder="e.g. Drink Water"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="audio_text" class="block text-xs font-semibold text-slate-600 mb-1">Audio text (what the board will say)</label>
            <div class="flex gap-2">
                <input id="audio_text" name="audio_text" value="{{ old('audio_text', $icon?->audio_text) }}" required maxlength="150" placeholder="e.g. I want to drink water."
                       class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button type="button" id="try-voice" class="text-sm font-semibold border border-slate-300 rounded-lg px-3 hover:bg-slate-50">▶ Try</button>
            </div>
        </div>
        <div>
            <label for="category" class="block text-xs font-semibold text-slate-600 mb-1">Category</label>
            <input id="category" name="category" list="category-options" value="{{ old('category', $icon?->category) }}" required maxlength="50" placeholder="Choose or type a category"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <datalist id="category-options">
                @foreach ($categories as $cat)<option value="{{ $cat }}"></option>@endforeach
            </datalist>
            <div class="flex flex-wrap gap-1.5 mt-2">
                @foreach ($categories as $cat)
                    <button type="button" class="cat-chip text-xs px-2.5 py-1 rounded-full border border-slate-200 bg-slate-50 hover:bg-white" data-value="{{ $cat }}">{{ $cat }}</button>
                @endforeach
            </div>
        </div>
        <div class="pt-2 flex gap-3">
            <button class="bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-6 py-2.5 rounded-lg">{{ $editing ? 'Save changes' : 'Add icon' }}</button>
            <a href="{{ route('communication.boards.show', $board->board_id) }}" class="text-sm font-semibold text-slate-600 px-4 py-2.5">Cancel</a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const img = document.getElementById('preview');
        if (!file) return;
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        document.getElementById('preview-empty').classList.add('hidden');
    });
    document.querySelectorAll('.cat-chip').forEach(function (chip) {
        chip.addEventListener('click', function () { document.getElementById('category').value = chip.dataset.value; });
    });
    document.getElementById('try-voice').addEventListener('click', function () {
        const text = document.getElementById('audio_text').value.trim();
        if (!text) return;
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(new SpeechSynthesisUtterance(text));
        } else {
            alert('Voice output is not supported in this browser. The board will show the text instead: ' + text);
        }
    });
</script>
@endpush
