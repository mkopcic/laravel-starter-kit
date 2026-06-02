@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header mt-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title">Dashboard</h2>
            <div class="text-secondary mt-1">
                Welcome back, {{ auth()->user()->name }}
            </div>
        </div>
    </div>
</div>

<div class="row row-cards mt-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Plan</div>
                <div class="h3 mb-0">{{ auth()->user()->getCurrentPlan()?->name ?? 'Free' }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Role</div>
                <div class="h3 mb-0">{{ auth()->user()->getRoleNames()->first() ?? '—' }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Member since</div>
                <div class="h3 mb-0">{{ auth()->user()->created_at->format('M Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Subscription</div>
                <div class="h3 mb-0">
                    @if(auth()->user()->subscribed('default'))
                        <span class="badge bg-green-lt">Active</span>
                    @else
                        <span class="badge badge-outline">Free</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
