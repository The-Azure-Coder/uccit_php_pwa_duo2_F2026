<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Dashboard') }} | {{ config('app.name', 'UCC IT Portal') }}</title>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @PwaHead
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <div class="admin-layout">
        @include('layouts.partials.admin-sidebar')
        <div class="admin-main">
            @include('layouts.partials.admin-header')
            <main class="dashboard-content">
                {{ $slot }}
            </main>
        </div>
    </div>
    @include('layouts.partials.email-fab')
    @RegisterServiceWorkerScript
</body>
</html>
