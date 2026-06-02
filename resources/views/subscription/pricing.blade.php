@extends('layouts.app')
@section('title', 'Pricing')
@section('content')
<div class="page-header mt-4"><div class="row align-items-center"><div class="col"><h2 class="page-title">Choose a Plan</h2></div></div></div>
<div class="row row-cards mt-3">
    @foreach(\App\Models\Plan::where('is_active', true)->orderBy('sort_order')->get() as $plan)
    <div class="col-md-4">
        <div class="card {{ auth()->user()->getCurrentPlan()?->slug === $plan->slug ? 'border-primary' : '' }}">
            <div class="card-body">
                @if(auth()->user()->getCurrentPlan()?->slug === $plan->slug)
                    <div class="mb-2"><span class="badge bg-primary">Current plan</span></div>
                @endif
                <h3 class="card-title">{{ $plan->name }}</h3>
                <div class="display-5 fw-bold my-3">€{{ number_format($plan->price, 2) }}<span class="fs-6 fw-normal opacity-50">/mo</span></div>
                <p class="text-secondary">{{ $plan->description }}</p>
                <ul class="list-unstyled mb-4">
                    @foreach($plan->features ?? [] as $feature)
                        <li class="mb-1"><i class="ti ti-circle-check text-success me-2"></i>{{ $feature }}</li>
                    @endforeach
                </ul>
                @if(auth()->user()->getCurrentPlan()?->slug !== $plan->slug)
                    @if(!$plan->isFree() && $plan->stripe_price_id)
                        <form method="POST" action="{{ route('subscription.checkout') }}">
                            @csrf<input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button class="btn btn-primary w-100">Get {{ $plan->name }}</button>
                        </form>
                    @elseif(!$plan->isFree())
                        <button class="btn btn-secondary w-100" disabled>Coming soon</button>
                    @endif
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
