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
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    @vite(['resources/scss/bootstrap.scss', 'resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="az-ui">
    <div id="az-shell" class="az-shell">
        @include('layouts.navigation')
        <div class="az-main">
            @isset($header)
                <header class="bg-white">
                    <div class="container-fluid mx-auto py-3 px-4 px-sm-3 px-lg-4 d-flex align-items-center gap-2">
                        <button type="button" id="az-mobile-menu-toggle" class="az-icon-button az-mobile-menu-toggle" aria-label="{{ __('core.nav.open_menu') }}" aria-controls="az-sidebar" aria-expanded="false">☰</button>
                        <div class="flex-grow-1 az-min-width-0">{{ $header }}</div>
                    </div>
                </header>
            @endisset
            <main>{{ $slot }}</main>
        </div>
    </div>
    <x-confirm-delete />
    <script>
        (() => {
            const shell = document.getElementById('az-shell');
            const toggle = document.getElementById('az-sidebar-toggle');
            const mobileToggle = document.getElementById('az-mobile-menu-toggle');
            const sidebar = document.getElementById('az-sidebar');
            if (!toggle || !sidebar) return;
            const desktop = () => window.matchMedia('(min-width: 992px)').matches;
            const sync = () => {
                const collapsed = shell.classList.contains('az-collapsed');
                const mobileOpen = shell.classList.contains('az-mobile-open');
                toggle.setAttribute('aria-expanded', String(!collapsed));
                toggle.setAttribute('aria-label', collapsed ? '{{ __('core.nav.expand_menu') }}' : '{{ __('core.nav.collapse_menu') }}');
                if (mobileToggle) {
                    mobileToggle.setAttribute('aria-expanded', String(mobileOpen));
                    mobileToggle.setAttribute('aria-label', mobileOpen ? '{{ __('core.nav.close_menu') }}' : '{{ __('core.nav.open_menu') }}');
                }
            };
            try { if (desktop() && localStorage.getItem('az-sidebar-collapsed') === '1') shell.classList.add('az-collapsed'); } catch (_) {}
            toggle.addEventListener('click', () => {
                if (!desktop()) return;
                shell.classList.toggle('az-collapsed');
                try { localStorage.setItem('az-sidebar-collapsed', shell.classList.contains('az-collapsed') ? '1' : '0'); } catch (_) {}
                sync();
            });
            if (mobileToggle) mobileToggle.addEventListener('click', () => {
                shell.classList.toggle('az-mobile-open');
                sync();
            });
            shell.addEventListener('click', event => {
                if (!desktop() && event.target === shell) { shell.classList.remove('az-mobile-open'); sync(); }
            });
            document.addEventListener('keydown', event => { if (event.key === 'Escape') { shell.classList.remove('az-mobile-open'); sync(); } });
            window.addEventListener('resize', () => { shell.classList.remove('az-mobile-open'); sync(); });
            document.querySelectorAll('.az-nav-group-toggle').forEach(button => {
                button.addEventListener('click', () => {
                    const child = button.nextElementSibling;
                    child.hidden = !child.hidden;
                    button.setAttribute('aria-expanded', String(!child.hidden));
                });
            });
            sync();
        })();
    </script>
</body>
</html>
