@extends('layouts.screening_portal')
@section('title', 'Notifications')
@section('page_title', 'Notification Dashboard')
@section('page_subtitle', 'Stay updated with your assessment reminders, screening results and recommended next steps.')
@section('content')
@include('notifications.dashboard')
@include('notifications.filters')
<div class="space-y-3">
    @forelse($notifications as $notification)
        @php
            $alert = in_array($notification->n_type, \App\Models\Notification::ALERTS);
            $icon = $alert ? 'alert' : (in_array($notification->n_type, \App\Models\Notification::REMINDERS) ? 'calendar' : 'mail');
        @endphp
        <article class="bg-white rounded-xl border border-slate-200 shadow-sm flex flex-wrap sm:flex-nowrap items-center gap-3 p-3">
            <span class="w-2 h-2 rounded-full flex-shrink-0 {{ $notification->n_status === 'unread' ? 'bg-teal-primary' : 'bg-transparent' }}" aria-label="{{ $notification->n_status }}"></span>
            <span class="p-3 rounded-lg flex-shrink-0 {{ $alert ? 'bg-red-50 text-red-600' : 'bg-ice text-teal-primary' }}">@include('notifications.icon', ['icon' => $icon])</span>
            <div class="flex-1 min-w-[140px]">
                <h2 class="text-sm font-semibold text-slate-800">{{ $notification->n_type }}</h2>
                <p class="mt-1 text-xs text-slate-500 truncate">{{ \Illuminate\Support\Str::limit($notification->n_message, 100) }}</p>
            </div>
            <time class="text-xs text-slate-500 whitespace-nowrap">{{ $notification->n_date->isToday() ? 'Today' : $notification->n_date->format('d M Y') }}, {{ \Carbon\Carbon::parse($notification->n_time)->format('g:i A') }}</time>
            <form method="POST" action="{{ route('notifications.read', $notification->notification_id) }}">@csrf @method('PATCH')
                <button class="border border-slate-400 rounded-full px-5 py-1.5 text-xs hover:bg-ice">View&nbsp; ◉</button>
            </form>
            @include('notifications.delete-menu')
        </article>
    @empty
        <div class="bg-white border border-dashed border-slate-300 rounded-xl text-center py-16 text-slate-500">
            <p class="font-semibold">No notifications found</p><p class="text-sm mt-2">New notifications will appear here.</p>
        </div>
    @endforelse
</div>
@if($notifications->hasPages())<div class="mt-5">{{ $notifications->links() }}</div>@endif
@endsection
