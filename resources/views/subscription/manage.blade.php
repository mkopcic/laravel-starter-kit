@extends('layouts.app')
@section('title', 'Subscription')
@section('content')
<div class="page-header mt-4"><div class="row align-items-center"><div class="col"><h2 class="page-title">Subscription</h2></div></div></div>
<div class="row mt-3"><div class="col-lg-6">
    <div class="card">
        <div class="card-body">
            @php $plan = auth()->user()->getCurrentPlan(); @endphp
            <h3 class="card-title">Current Plan</h3>
            <div class="h2 mb-1">{{ $plan?->name ?? 'Free' }}</div>
            <p class="text-secondary">{{ $plan?->description }}</p>
            @if(auth()->user()->subscribed('default'))
                @php $sub = auth()->user()->subscription('default'); @endphp
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Status</span><span class="badge bg-green-lt">{{ ucfirst($sub->stripe_status) }}</span>
                    </div>
                    @if($sub->ends_at)
                    <div class="d-flex justify-content-between mb-1">
                        <span>Cancels on</span><span>{{ $sub->ends_at->format('d M Y') }}</span>
                    </div>
                    @endif
                </div>
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('billing.portal') }}" class="btn btn-primary">
                        <i class="ti ti-credit-card me-1"></i>Billing Portal
                    </a>
                    <a href="{{ route('subscription.pricing') }}" class="btn btn-ghost-secondary">Change Plan</a>
                </div>
            @else
                <a href="{{ route('subscription.pricing') }}" class="btn btn-primary mt-3">
                    <i class="ti ti-rocket me-1"></i>Upgrade Plan
                </a>
            @endif
        </div>
    </div>
</div></div>
@endsection
