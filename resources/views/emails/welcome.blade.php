@extends('emails.layout', ['title' => 'Welcome to ' . config('app.name')])

@section('content')
    <h2>Welcome, {{ $user->name }}! 👋</h2>

    <p>Your account has been successfully created. We're glad to have you on board.</p>

    <p>You are currently on the <strong>Free Plan</strong>. You can upgrade any time from your dashboard.</p>

    <p style="text-align: center; margin: 28px 0;">
        <a href="{{ $dashboardUrl }}" class="btn">Go to your dashboard</a>
    </p>

    <p class="muted">If the button doesn't work, copy and paste this link into your browser:<br>{{ $dashboardUrl }}</p>

    <p>Thank you for joining {{ config('app.name') }}!</p>
@endsection
