@extends('layouts.public')
@section('title', 'Terms of Service — ' . config('app.name'))
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-8">
    <h1 class="mb-4">Terms of Service</h1>
    <p class="text-secondary">Last updated: {{ date('F j, Y') }}</p><hr class="my-4">
    <p>By accessing {{ config('app.name') }}, you agree to be bound by these Terms of Service.</p>
    <h2 class="h4 mt-4">Use of Service</h2>
    <p>You may use our service only as permitted by law and these terms.</p>
    <h2 class="h4 mt-4">Subscriptions & Billing</h2>
    <p>Paid plans are billed monthly in advance. Cancel anytime via the billing portal.</p>
    <h2 class="h4 mt-4">Contact</h2>
    <p>Questions? Email <a href="mailto:{{ config('app.admin_email') }}">{{ config('app.admin_email') }}</a>.</p>
</div></div></div>
@endsection
