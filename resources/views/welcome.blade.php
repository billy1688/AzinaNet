<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>


    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />


    @vite(['resources/scss/bootstrap.scss', 'resources/js/app.js'])
</head>
<body class="bg-white text-body">

    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center px-4">


        <div class="mb-4 text-center">
            <h1 class="display-5 fw-bold text-body">
                {{ config('app.name') }}
            </h1>
            <p class="mt-2 text-body-secondary small">
                {{ __('core.home.subtitle') }}
            </p>
        </div>


        <div class="d-flex flex-column flex-sm-row gap-4">
            @auth

                <a href="{{ route('dashboard') }}"
                   class="btn btn-primary btn-lg">
                    {{ __('core.home.dashboard') }}
                </a>
            @else

                <a href="{{ route('login') }}"
                   class="btn btn-primary btn-lg">
                    {{ __('core.home.login') }}
                </a>

                <a href="{{ route('register') }}"
                   class="btn btn-outline-secondary btn-lg">
                    {{ __('core.home.register') }}
                </a>
            @endauth
        </div>


        <div class="mt-5 text-center small text-body-secondary">
            &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('core.home.rights') }}
        </div>
    </div>

</body>
</html>
