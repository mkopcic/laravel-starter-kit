<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Starter Kit'))</title>

    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#206bc4">

    <link href="/vendor/tabler/css/tabler.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <script>
        if (!localStorage.getItem('tablerTheme')) {
            localStorage.setItem('tablerTheme', 'dark');
        }
    </script>

    @livewireStyles
    @stack('styles')
</head>
<body>
    <script src="/vendor/tabler/js/tabler-theme.min.js"></script>

    <div class="page">
        @include('partials.navigation')

        <div class="page-wrapper">
            <div class="page-body">
                <div class="container-xl">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible mt-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible mt-3" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @hasSection('content')
                        @yield('content')
                    @else
                        {{ $slot ?? '' }}
                    @endif
                </div>
            </div>

            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl py-2 d-flex justify-content-between align-items-center">
                    <div>© {{ date('Y') }} {{ config('app.name') }}</div>
                    <div class="d-flex gap-3">
                        <a href="{{ route('privacy-policy') }}" class="link-secondary">Privacy</a>
                        <a href="{{ route('terms-of-service') }}" class="link-secondary">Terms</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="/vendor/tabler/js/tabler.min.js"></script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
