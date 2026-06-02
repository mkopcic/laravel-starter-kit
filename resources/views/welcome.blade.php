@extends('layouts.public')

@section('title', config('app.name') . ' — Build something great')

@section('content')
<div class="container-xl py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold">{{ config('app.name') }}</h1>
            <p class="lead opacity-75 mt-3">A production-ready Laravel Starter Kit with auth, billing, roles, media, and monitoring — all wired up and ready to go.</p>
            <div class="d-flex gap-3 mt-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Get started free</a>
                    <a href="{{ route('login') }}" class="btn btn-ghost-secondary btn-lg">Sign in</a>
                @endauth
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <div class="row g-3">
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-2"><i class="ti ti-lock text-primary" style="font-size:2rem"></i></div>
                            <div class="fw-bold">Auth + Roles</div>
                            <div class="small opacity-75">Laravel UI + spatie/permission</div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-2"><i class="ti ti-credit-card text-green" style="font-size:2rem"></i></div>
                            <div class="fw-bold">Stripe Billing</div>
                            <div class="small opacity-75">Laravel Cashier + Plans</div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-2"><i class="ti ti-layout-dashboard text-orange" style="font-size:2rem"></i></div>
                            <div class="fw-bold">Admin Panel</div>
                            <div class="small opacity-75">Filament 5</div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-2"><i class="ti ti-activity text-red" style="font-size:2rem"></i></div>
                            <div class="fw-bold">Monitoring</div>
                            <div class="small opacity-75">Telescope + Pulse + Horizon</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
