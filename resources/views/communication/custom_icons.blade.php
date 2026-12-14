@extends('layouts.aware_parent')

@section('title', 'My Custom Icons')
@section('page_title', 'My Custom Icons')
@section('page_subtitle', 'Every custom picture card you have added across your children\'s boards')

@section('content')
@if ($icons->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-10 text-center text-sm text-slate-500">
        You have not added any custom icons yet. Open a board and choose “Add icon”.
        <div class="mt-4"><a href="{{ route('communication.index') }}" class="font-semibold text-teal-primary hover:underline">Go to communication boards →</a></div>
    </div>
@else
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="text-left px-5 py-3">Icon</th>
                    <th class="text-left px-5 py-3">Audio text</th>
                    <th class="text-left px-5 py-3">Category</th>
                    <th class="text-left px-5 py-3">Child / Board</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($icons as $icon)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $icon->imageUrl() }}" alt="" class="w-12 h-12 rounded-lg object-cover bg-slate-100">
                                <span class="font-semibold text-slate-800">{{ $icon->icon_label }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-slate-600">“{{ $icon->audio_text }}”</td>
                        <td class="px-5 py-3">{{ $icon->category }}</td>
                        <td class="px-5 py-3">{{ $icon->c_name }}<div class="text-xs text-slate-500">{{ $icon->board_name }}</div></td>
                        <td class="px-5 py-3 text-right"><a href="{{ route('communication.icons.edit', $icon->icon_id) }}" class="text-sm font-semibold text-teal-primary hover:underline">Edit →</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
