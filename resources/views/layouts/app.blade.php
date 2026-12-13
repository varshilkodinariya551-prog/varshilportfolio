<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('portfolio.name').' · '.config('portfolio.role'))</title>
    <meta name="description" content="{{ config('portfolio.name') }}, freelance full-stack developer: Laravel web apps, React Native iOS/Android apps, REST APIs and Firebase.">
    <meta property="og:title" content="{{ config('portfolio.name') }} · Freelance {{ config('portfolio.role') }}">
    <meta property="og:description" content="{{ config('portfolio.tagline') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset(config('portfolio.photo_share')) }}">
    <meta name="theme-color" content="#0b1020">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'><rect width='64' height='64' rx='14' fill='%234f7cff'/><text x='50%' y='54%' text-anchor='middle' dominant-baseline='middle' font-family='Arial' font-weight='700' font-size='30' fill='white'>VK</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=4">
    <script>
        try { const t = localStorage.getItem('theme'); if (t) document.documentElement.dataset.theme = t; } catch (e) {}
    </script>
</head>
<body>
    @yield('content')
    <script src="{{ asset('js/site.js') }}?v=1" defer></script>
</body>
</html>
