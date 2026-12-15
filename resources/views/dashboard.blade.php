@extends('layouts.screening_portal')

@section('title', $isParent ? 'Parent Dashboard' : 'NGO Admin Dashboard')
@section('page_title', $isParent ? 'Parent Dashboard' : 'NGO Admin Dashboard')
@section('page_subtitle', $isParent
    ? 'Welcome back, ' . ($user->u_name ?? $user->username) . ' — manage your child profiles, screenings, and communication boards'
    : 'Monitor child profiles, M-CHAT-R screening outcomes, and referral follow-up statuses')

@section('content')
<div class="space-y-6">
    @if ($isParent)
        @include('dashboard._parent')
    @else
        @include('dashboard._admin')
    @endif
</div>
@endsection