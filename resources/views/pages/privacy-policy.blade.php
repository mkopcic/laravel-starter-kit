@extends('layouts.public')
@section('title', 'Privacy Policy — ' . config('app.name'))
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-8">
    <h1 class="mb-4">Privacy Policy</h1>
    <p class="text-secondary">Last updated: {{ date('F j, Y') }}</p><hr class="my-4">
    <p>This Privacy Policy describes how {{ config('app.name') }} collects, uses, and shares information about you.</p>
    <h2 class="h4 mt-4">Information We Collect</h2>
    <p>We collect information you provide directly, such as when you create an account, subscribe to a plan, or contact support.</p>
    <h2 class="h4 mt-4">How We Use Your Information</h2>
    <p>We use collected information to provide, maintain, and improve our services, process transactions, and send related communications.</p>
    <h2 class="h4 mt-4">Contact</h2>
    <p>Questions? Email <a href="mailto:{{ config('app.admin_email') }}">{{ config('app.admin_email') }}</a>.</p>
</div></div></div>
@endsection
