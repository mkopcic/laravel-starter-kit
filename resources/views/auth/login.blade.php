<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in — {{ config('app.name') }}</title>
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
                <h2 class="h2 text-center mb-4">Sign in to your account</h2>
                <form method="POST" action="{{ route('login') }}" autocomplete="off" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="your@email.com" autocomplete="email" autofocus required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label">
                            Password
                            @if (Route::has('password.request'))
                                <span class="form-label-description">
                                    <a href="{{ route('password.request') }}">Forgot password?</a>
                                </span>
                            @endif
                        </label>
                        <div class="input-group input-group-flat">
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Password" autocomplete="current-password" required>
                            <span class="input-group-text">
                                <a href="#" class="link-secondary"
                                   onclick="event.preventDefault(); var p = this.closest('.input-group').querySelector('input[type]'); p.type = p.type === 'password' ? 'text' : 'password';">
                                    <i class="ti ti-eye"></i>
                                </a>
                            </span>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                            <span class="form-check-label">Remember me on this device</span>
                        </label>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">Sign in</button>
                    </div>
                </form>
            </div>
        </div>
        @if (Route::has('register'))
            <div class="text-center text-secondary mt-3">
                Don't have account yet? <a href="{{ route('register') }}" tabindex="-1">Sign up</a>
            </div>
        @endif
    </div>
</div>
<script src="/vendor/tabler/js/tabler.min.js"></script>
</body>
</html>
