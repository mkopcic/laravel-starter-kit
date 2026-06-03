@extends('emails.layout', ['title' => 'New user registered'])

@section('content')
    <h2>New user registered</h2>

    <p>A new user has just created an account on {{ config('app.name') }}.</p>

    <div class="panel">
        <div class="panel-row"><strong>Name:</strong> {{ $userName }}</div>
        <div class="panel-row"><strong>Email:</strong> {{ $userEmail }}</div>
        <div class="panel-row"><strong>Registered at:</strong> {{ now()->format('Y-m-d H:i') }}</div>
    </div>

    <p style="text-align: center; margin: 28px 0;">
        <a href="{{ $usersUrl }}" class="btn">View users</a>
    </p>
@endsection
