<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('logo-192.png') }}" sizes="192x192">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/scss/bootstrap.scss', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary">
    <main class="min-vh-100 d-flex flex-column justify-content-center align-items-center p-3">
        <a href="{{ route('home') }}" class="mb-3" aria-label="{{ config('app.name') }}"><x-application-logo class="core-logo core-logo-lg" /></a>
        <div class="card shadow-sm w-100 core-auth-width"><div class="card-body p-4">{{ $slot }}</div></div>
    </main>
</body>
</html>
