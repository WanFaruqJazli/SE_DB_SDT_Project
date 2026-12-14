<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>@yield('title', 'My Talking Board') — AWARE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', 'Inter', sans-serif; background: #FFF8EC; color: #1E293B; -webkit-tap-highlight-color: transparent; }
        .card { transition: transform .12s ease, box-shadow .12s ease; }
        .card:active, .card.is-speaking { transform: scale(.96); }
        .card.is-speaking { box-shadow: 0 0 0 6px #2B7A96; }
        .bg-teal-primary { background-color: #2B7A96; }
    </style>
</head>
<body class="min-h-screen antialiased select-none">
    @yield('content')
    @stack('scripts')
</body>
</html>
