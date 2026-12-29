<fieldset data-report-scope="{{ $type }}" @disabled(! $active) @if (! $active) hidden @endif>
    <legend class="text-sm font-medium text-slate-700">{{ $label }}</legend>
    <label for="{{ $field }}_search" class="sr-only">{{ $searchLabel }}</label>
    <input id="{{ $field }}_search" type="search" data-scope-search autocomplete="off"
           placeholder="{{ $searchLabel }}" aria-controls="{{ $field }}"
           class="mt-1 block w-full rounded-lg border border-slate-300 p-2 text-sm">
    <label for="{{ $field }}" class="sr-only">Select {{ strtolower($label) }}</label>
    <select id="{{ $field }}" name="{{ $field }}" @required($active)
            class="mt-2 block w-full rounded-lg border border-slate-300 p-2">
        <option value="">Select {{ strtolower($label) }}</option>
        @foreach ($options as $id => $text)
            <option value="{{ $id }}" @selected((string) $selected === (string) $id)>{{ $text }}</option>
        @endforeach
    </select>
    <p data-scope-empty aria-live="polite" @if ($options->isNotEmpty()) hidden @endif class="mt-2 text-xs text-slate-500">
        {{ $options->isEmpty() ? 'No completed screening records are available.' : 'No matches found.' }}
    </p>
</fieldset>
