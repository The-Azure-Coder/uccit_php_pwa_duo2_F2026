<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Admin Login') }} | {{ config('app.name', 'UCC IT Portal') }}</title>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @PwaHead
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <section class="login-section">
        <div class="login-container">
            <div class="login-banner">
                <div class="logo">
                    <a href="{{ url('/') }}" aria-label="UCC IT Portal home">
                        <img src="{{ asset('images/logo.png') }}" alt="University of the Commonwealth Caribbean logo">
                    </a>
                </div>
                <div class="wlc-heading">
                    <h1>Welcome<br><span class="highlight">back.</span></h1>
                    <p>To our IT Portal that provides seamless access to administrative tools and resources.</p>
                </div>
            </div>
            <div class="login-form">
                <small>ADMIN PORTAL</small>
                <h1>Login</h1>
                <p>Enter your account credentials to access the dashboard.</p>
                {{ $slot }}
            </div>
        </div>
    </section>
    @include('layouts.partials.email-fab')
    @RegisterServiceWorkerScript
</body>
</html>
