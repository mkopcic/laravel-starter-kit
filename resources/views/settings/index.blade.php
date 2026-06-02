@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="page-header mt-4">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title">Settings</h2>
        </div>
    </div>
</div>

<div class="row mt-3 g-4">
    <div class="col-lg-6">
        <livewire:two-factor-auth />
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-key me-2 text-primary"></i>API Tokens</h3>
            </div>
            <div class="card-body">
                <p class="text-secondary">Generate personal API tokens to authenticate with the REST API.</p>
                <a href="#" class="btn btn-primary" onclick="alert('API token management — implement as needed.')">
                    <i class="ti ti-plus me-1"></i>New Token
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
