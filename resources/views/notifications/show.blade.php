@extends('layouts.screening_portal')
@section('title', 'Notification Details')
@section('page_title', 'Notification Dashboard')
@section('page_subtitle', 'Stay updated with your assessment reminders, screening results and recommended next steps.')
@section('content')
@include('notifications.dashboard')
@include('notifications.filters', ['filter' => 'all', 'search' => ''])
<article class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 min-h-[420px]">
    <div class="flex items-center gap-3 mb-6">
        @php $alert = in_array($notification->n_type, \App\Models\Notification::ALERTS); @endphp
        <span class="p-3 rounded-lg {{ $alert ? 'bg-red-50 text-red-600' : 'bg-ice text-teal-primary' }}">@include('notifications.icon', ['icon' => $alert ? 'alert' : 'mail'])</span>
        <h2 class="text-base font-semibold flex-1">{{ $notification->n_type }}</h2>
        <time class="text-xs text-slate-500">{{ $notification->n_date->format('d M Y') }}, {{ \Carbon\Carbon::parse($notification->n_time)->format('g:i A') }}</time>
        @include('notifications.delete-menu')
    </div>
    <div class="text-sm text-slate-700 whitespace-pre-wrap leading-relaxed">{{ $notification->n_message }}</div>
    @if(!$isAdmin && $notification->assessment_id && in_array($notification->n_type, \App\Models\Notification::RESULTS))
        <a href="{{ route('screening.result', $notification->assessment_id) }}" class="inline-block mt-6 text-teal-primary underline text-sm">View screening result</a>
    @endif
    <div class="mt-8"><a href="{{ route('notifications.index') }}" class="text-sm font-semibold text-teal-primary">← Back to notifications</a></div>
</article>
@endsection
