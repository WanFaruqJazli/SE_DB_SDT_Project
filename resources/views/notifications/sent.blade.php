@extends('layouts.app')
@section('heading','Sent Notifications')
@section('content')
<div class="toolbar"><a class="button" href="{{ route('notifications.create') }}">Send new follow-up</a></div>
@forelse($sent as $notification)
<section class="panel sent"><h2>{{ $notification->title }}</h2><p class="muted">{{ $notification->created_at->format('d M Y, g:ia') }}</p><p class="message">{{ $notification->message }}</p>@foreach($notification->recipients as $recipient)<p>To: {{ $recipient->user->name }} · {{ $recipient->read_at ? 'Read '.$recipient->read_at->format('d M Y, g:ia') : 'Unread' }}</p>@endforeach</section>
@empty<div class="empty panel">No follow-up messages sent yet.</div>@endforelse
{{ $sent->links('pagination::simple-default') }}
@endsection
