@extends('layouts.screening_portal')

@section('title', 'NGO Notifications')
@section('page_title', 'Notification Dashboard')
@section('page_subtitle', 'Monitor high-risk screening alerts and recommend appropriate next steps to parents.')

@section('content')
    @include('notifications.dashboard')
    @include('notifications.filters')

    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-sm font-semibold text-slate-700">Received notifications</h2>
        <span class="text-xs text-slate-500">{{ $notifications->total() }} notifications found</span>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notification)
            <article class="bg-white rounded-xl border border-slate-200 shadow-sm flex flex-wrap sm:flex-nowrap items-center gap-3 p-4">
                <span class="w-2 h-2 rounded-full shrink-0 {{ $notification->n_status === 'unread' ? 'bg-teal-primary' : 'bg-transparent' }}" aria-label="{{ $notification->n_status }}"></span>
                @if($notification->n_type === 'High-Risk Case Alert')
                    <span class="bg-red-50 text-red-600 p-3 rounded-lg">@include('notifications.icon', ['icon' => 'alert'])</span>
                @else
                    <span class="bg-ice text-teal-primary p-3 rounded-lg">@include('notifications.icon', ['icon' => 'mail'])</span>
                @endif
                <div class="flex-1 min-w-[180px]">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-semibold text-sm">{{ $notification->n_type }}</h3>
                        @if($notification->n_type === 'High-Risk Case Alert')
                            <span class="text-xs text-red-700 bg-red-50 rounded-full px-2 py-1">High risk</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1 break-words">{{ \Illuminate\Support\Str::limit($notification->n_message, 120) }}</p>
                    @if($notification->assessment_id)
                        <p class="text-xs text-slate-500 mt-1">Assessment #{{ $notification->assessment_id }}</p>
                    @endif
                </div>
                <time class="text-xs text-slate-500">{{ $notification->n_date->format('d M Y') }}, {{ substr($notification->n_time, 0, 5) }}</time>
                <form method="POST" action="{{ route('notifications.read', $notification->notification_id) }}">
                    @csrf
                    @method('PATCH')
                    <button class="border border-slate-400 rounded-full px-5 py-1.5 text-xs hover:bg-ice">View</button>
                </form>
                @include('notifications.delete-menu')
            </article>
        @empty
            <div class="bg-white border border-dashed border-slate-300 rounded-xl text-center p-12 text-slate-500">
                <p class="font-semibold">No notifications found</p>
                <p class="text-sm mt-2">High-risk alerts for your assigned children will appear here.</p>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="mt-5">{{ $notifications->links() }}</div>
    @endif
@endsection
