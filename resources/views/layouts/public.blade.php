<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Starter Kit'))</title>

    <link href="/vendor/tabler/css/tabler.min.css" rel="stylesheet">
    <link href="/vendor/tabler/css/tabler-marketing.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <script>
        if (!localStorage.getItem('tablerTheme')) {
            localStorage.setItem('tablerTheme', 'dark');
        }
    </script>

    @stack('styles')
</head>
<body class="antialiased">
    <script src="/vendor/tabler/js/tabler-theme.min.js"></script>

    <div class="wrapper d-flex flex-column min-vh-100">
        <header class="navbar navbar-expand-md navbar-transparent d-none d-lg-flex d-print-none">
            <div class="container-xl">
                <a href="{{ route('welcome') }}" class="navbar-brand navbar-brand-autodark">
                    <strong>{{ config('app.name') }}</strong>
                </a>
                <div class="navbar-nav flex-row order-md-last gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost-secondary">Sign in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="flex-grow-1">
            @yield('content')
        </main>

        <footer class="footer mt-auto">
            <div class="container">
                <div class="row text-center align-items-center flex-row-reverse">
                    <div class="col-lg-auto ms-lg-auto">
                        <ul class="list-inline list-inline-dots mb-0">
                            <li class="list-inline-item"><a href="{{ route('privacy-policy') }}" class="link-secondary">Privacy</a></li>
                            <li class="list-inline-item"><a href="{{ route('terms-of-service') }}" class="link-secondary">Terms</a></li>
                            <li class="list-inline-item"><a href="{{ route('contact') }}" class="link-secondary">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                        © {{ date('Y') }} {{ config('app.name') }}
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="/vendor/tabler/js/tabler.min.js"></script>
    @stack('scripts')
</body>
</html>
