<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password — {{ config('app.name') }}</title>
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
                <h2 class="h2 text-center mb-4">Set new password</h2>
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ $email ?? old('email') }}" placeholder="your@email.com" autofocus required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New password</label>
                        <div class="input-group input-group-flat">
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Min. 8 characters" autocomplete="new-password" required>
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
                    <div class="mb-3">
                        <label class="form-label">Confirm new password</label>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Repeat password" autocomplete="new-password" required>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">Reset password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="/vendor/tabler/js/tabler.min.js"></script>
</body>
</html>
