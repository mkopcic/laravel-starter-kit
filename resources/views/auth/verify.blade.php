<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Email — {{ config('app.name') }}</title>
    <link href="/vendor/tabler/css/tabler.min.css" rel="stylesheet">
    <script>if (!localStorage.getItem('tablerTheme')) { localStorage.setItem('tablerTheme', 'dark'); }</script>
</head>
<body class="d-flex flex-column">
<script src="/vendor/tabler/js/tabler-theme.min.js"></script>
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <a href="{{ route('welcome') }}" class="navbar-brand navbar-brand-autodark">
                <strong class="h2">{{ config('app.name') }}</strong>
            </a>
        </div>
        <div class="card card-md">
            <div class="card-body text-center py-4">
                <div class="mb-3">
                    <i class="ti ti-mail text-primary" style="font-size:3rem"></i>
                </div>
                <h2 class="h2 mb-2">Verify your email</h2>
                <p class="text-secondary mb-4">
                    We've sent a verification link to <strong>{{ auth()->user()->email }}</strong>.<br>
                    Please check your inbox and click the link to activate your account.
                </p>

                @if (session('resent'))
                    <div class="alert alert-success mb-3">A new verification link has been sent.</div>
                @endif

                <form method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100">Resend verification email</button>
                </form>
            </div>
        </div>
        <div class="text-center text-secondary mt-3">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link p-0 text-secondary">Sign out</button>
            </form>
        </div>
    </div>
</div>
<script src="/vendor/tabler/js/tabler.min.js"></script>
</body>
</html>
