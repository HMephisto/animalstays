<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Find a cozy stay for your pet at AnimalStays. Explore rooms, compare facilities, and check your dates.')">

    <title>@yield('title', 'AnimalStays')</title>

    <link rel="preload" href="{{ asset('fonts/gloock-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/nunito-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="as-public-page d-flex flex-column min-vh-100">
    @include('partials.public-header')
    @yield('content')
    @include('partials.public-footer')
    @stack('scripts')
</body>
</html>