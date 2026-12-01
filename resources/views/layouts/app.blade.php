<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'UCC IT Portal'))</title>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @PwaHead
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portal-body public-home">
    @include('layouts.navigation')
    @isset($header)
        <div class="portal-page-heading">{{ $header }}</div>
    @endisset
    <main class="portal-main">
        {{ $slot }}
    </main>
    @include('layouts.partials.footer')
    @include('layouts.partials.email-fab')
    @RegisterServiceWorkerScript
</body>
</html>
