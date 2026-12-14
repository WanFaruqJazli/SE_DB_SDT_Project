@extends('layouts.screening_portal')

@section('title', 'NGO Alert Details')
@section('page_title', 'Notification Dashboard')
@section('page_subtitle', 'Review screening alerts and recommended follow-up actions.')

@section('content')
    @include('notifications.dashboard')
    @include('notifications.filters', ['filter' => 'all', 'search' => ''])

    <article class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 min-h-[420px]">
        <div class="flex items-center gap-3 mb-6">
            @if($notification->n_type === 'High-Risk Case Alert')
                <span class="p-3 rounded-lg bg-red-50 text-red-600">@include('notifications.icon', ['icon' => 'alert'])</span>
            @else
                <span class="p-3 rounded-lg bg-ice text-teal-primary">@include('notifications.icon', ['icon' => 'mail'])</span>
            @endif
            <div class="flex-1">
                <h2 class="font-semibold">{{ $notification->n_type }}</h2>
                <time class="text-xs text-slate-500">{{ $notification->n_date->format('d M Y') }}, {{ substr($notification->n_time, 0, 5) }}</time>
            </div>
            @include('notifications.delete-menu')
        </div>

        @if($notification->n_type === 'High-Risk Case Alert')
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-5">
                <p class="text-sm font-semibold text-red-700">High-risk screening result</p>
                @if($notification->assessment_id)
                    <p class="text-xs text-slate-600 mt-1">Assessment reference: #{{ $notification->assessment_id }}</p>
                @endif
                <p class="text-xs text-slate-600 mt-1">A screening result is not a diagnosis.</p>
            </div>
        @endif
        <p class="text-sm whitespace-pre-wrap leading-relaxed text-slate-700">{{ $notification->n_message }}</p>

        @if($notification->n_type === 'High-Risk Case Alert')
            <div class="border-t border-slate-200 mt-8 pt-5">
                <h3 class="font-semibold text-sm mb-2">Recommended actions for NGO staff</h3>
                <p class="text-sm text-slate-500 mb-4">Review the case in the report dashboard or send a follow-up recommendation to the parent.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('notifications.report', ['alert' => $notification->notification_id]) }}" class="bg-teal-primary text-white rounded-lg px-4 py-2 text-sm font-semibold">Go to Report Dashboard →</a>
                    <a href="{{ route('notifications.create') }}" class="border border-slate-300 text-teal-primary rounded-lg px-4 py-2 text-sm font-semibold">Send recommendation</a>
                </div>
            </div>
        @endif
        <a href="{{ route('notifications.index') }}" class="inline-block mt-8 text-teal-primary text-sm font-semibold">← Back to notifications</a>
    </article>
@endsection
