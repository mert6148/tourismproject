<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Thoughtful trips for curious people. Find your next favorite place with Elsewhere.')">
    <title>@yield('title', 'Elsewhere Travel') — Elsewhere</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    @include('header')

    <main id="main-content">
        @yield('content')
    </main>

    @if (request()->routeIs('destinations.index', 'destinations.show', 'trips.index', 'trips.show'))
        @include('aside')
    @endif

    @include('footer')
</body>
</html>
