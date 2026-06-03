@extends('emails.layout', ['title' => 'Authentication activity'])

@section('content')
    <h2>{{ $action === 'login' ? 'User signed in' : 'User signed out' }}</h2>

    <p>A {{ $action === 'login' ? 'sign-in' : 'sign-out' }} event was recorded on {{ config('app.name') }}.</p>

    <div class="panel">
        <div class="panel-row"><strong>User:</strong> {{ $userName }} ({{ $userEmail }})</div>
        <div class="panel-row"><strong>Event:</strong> {{ ucfirst($action) }}</div>
        <div class="panel-row"><strong>Time:</strong> {{ $time }}</div>
        <div class="panel-row"><strong>IP address:</strong> {{ $ip ?? 'unknown' }}</div>
        <div class="panel-row"><strong>Device:</strong> {{ $userAgent ?? 'unknown' }}</div>
    </div>

    <p class="muted">You receive this email because authentication notifications are enabled for administrators.</p>
@endsection
