@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2">Total Users</h6>
                            <h2 class="card-title mb-0">{{ $stats['total_users'] }}</h2>
                        </div>
                        <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2">Categories</h6>
                            <h2 class="card-title mb-0">{{ $stats['total_categories'] }}</h2>
                        </div>
                        <i class="bi bi-tags" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2">Menu Items</h6>
                            <h2 class="card-title mb-0">{{ $stats['total_menus'] }}</h2>
                        </div>
                        <i class="bi bi-cup-hot" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2">Total Orders</h6>
                            <h2 class="card-title mb-0">{{ $stats['total_orders'] }}</h2>
                        </div>
                        <i class="bi bi-receipt" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.categories.create') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-circle text-success"></i> Add New Category
                    </a>
                    <a href="{{ route('admin.menus.create') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-circle text-success"></i> Add New Menu
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-plus-circle text-success"></i> Add New User
                    </a>
                    <a href="{{ route('admin.activity-logs.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-clock-history text-info"></i> View Activity Logs
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Management</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-tags"></i> Manage Categories
                    </a>
                    <a href="{{ route('admin.menus.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-cup-hot"></i> Manage Menus
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-people"></i> Manage Users
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
