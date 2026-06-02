@extends('layouts.app')

@section('title', 'AI Assistant')

@section('content')
<div class="page-header mt-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title">AI Assistant</h2>
            <div class="text-secondary mt-1">Powered by Claude</div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-lg-8 col-xl-6">
        <livewire:ai-chat />
    </div>
</div>
@endsection
