@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="page-header mt-4">
    <div class="row align-items-center">
        <div class="col"><h2 class="page-title">Users</h2></div>
        <div class="col-auto">
            <a href="{{ route('filament.admin.resources.users.index') }}" class="btn btn-primary">
                <i class="ti ti-layout-dashboard me-1"></i>Manage in Filament
            </a>
        </div>
    </div>
</div>
<div class="card mt-3">
    <div class="card-body p-0">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Plan</th><th>Joined</th><th></th></tr></thead>
            <tbody>
                @foreach(\App\Models\User::with('roles')->latest()->paginate(20) as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar avatar-sm">{{ substr($user->name, 0, 1) }}</span>
                            {{ $user->name }}
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>@foreach($user->roles as $role)<span class="badge bg-blue-lt">{{ $role->name }}</span>@endforeach</td>
                    <td>{{ $user->getCurrentPlan()?->name ?? 'Free' }}</td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        @if(!$user->hasRole('Administrator'))
                            <a href="{{ route('impersonate', $user->id) }}" class="btn btn-sm btn-ghost-secondary">
                                <i class="ti ti-user-check me-1"></i>Impersonate
                            </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
