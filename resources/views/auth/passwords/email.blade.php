<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password — {{ config('app.name') }}</title>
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
            <div class="card-body">
                <h2 class="h2 text-center mb-2">Forgot password</h2>
                <p class="text-secondary text-center mb-4">Enter your email and we'll send you a reset link.</p>

                @if (session('status'))
                    <div class="alert alert-success mb-3">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="your@email.com" autofocus required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">Send reset link</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center text-secondary mt-3">
            Remembered it? <a href="{{ route('login') }}">Sign in</a>
        </div>
    </div>
</div>
<script src="/vendor/tabler/js/tabler.min.js"></script>
</body>
</html>
