<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — AWARE Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body class="antialiased">
@php
    $authUser = Auth::user();
    $isParent = ($authUser?->u_role ?? 'parent') === 'parent';
    $displayName = $authUser?->u_name ?? $authUser?->username ?? 'User';
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('') ?: 'U';

    $dashboardUrl = route('dashboard');
    $notificationsUrl = route('notifications.index');

    $unreadNotificationCount = 0;
    if ($authUser) {
        $navRecipient = \App\Models\NotificationRecipient::firstOrCreate(
            ['username' => $authUser->username],
            [
                'r_name'        => $displayName,
                'r_email'       => $authUser->u_email ?? ($authUser->username . '@aware.local'),
                'date_received' => now()->toDateString(),
                'time_received' => now()->toTimeString(),
            ]
        );
        $unreadNotificationCount = $navRecipient->notifications()->where('n_status', 'unread')->count();
    }
@endphp
    @include('layouts.partials.sidebar')

    <div id="aware-main-wrapper">
        @include('layouts.partials.header')

        <main class="p-8 max-w-5xl w-full mx-auto pb-24">
            @include('layouts.partials.toast')
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>