<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Coders.lk Commercial ERP' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
@php($currentUser = auth()->user())
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand-box">
            <div class="brand-mark-wrap">
                <img src="{{ asset('images/coderslk-logo-transparent.png') }}" alt="Coders.lk logo" class="brand-mark">
            </div>
            <h4 class="mb-1">Coders.lk</h4>
            <p class="mb-0 text-white-50">Commercial ERP</p>
        </div>
        <nav class="nav flex-column gap-2">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">{{ $currentUser?->dashboardLabel() ?? 'Dashboard' }}</a>
            @can('clients.view')
                <a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" href="{{ route('clients.index') }}">Clients</a>
            @endcan
            @can('projects.view')
                <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">Projects</a>
            @endcan
            @can('employees.view')
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Users</a>
            @endcan
            @can('quotations.view')
                <a class="nav-link {{ request()->routeIs('quotations.*') ? 'active' : '' }}" href="{{ route('quotations.index') }}">Quotations</a>
            @endcan
            @can('invoices.view')
                <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}" href="{{ route('invoices.index') }}">Invoices</a>
            @endcan
            @can('payments.view')
                <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">Payments</a>
            @endcan
            @can('expenses.view')
                <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">Expenses</a>
            @endcan
            @role('Super Admin')
                <a class="nav-link {{ request()->routeIs('trash.*') ? 'active' : '' }}" href="{{ route('trash.index') }}">Trash</a>
            @endrole
        </nav>
    </aside>
    <main class="main-content">
        <div class="topbar">
            <div>
                <div class="eyebrow">Coders.lk ERP</div>
                <div class="page-title">{{ $heading ?? 'Dashboard' }}</div>
                @isset($subheading)
                    <p class="text-secondary mb-0">{{ $subheading }}</p>
                @endisset
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="fw-bold">{{ $currentUser?->name }}</div>
                    <div class="text-secondary small">{{ $currentUser?->getRoleNames()->implode(', ') }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-dark">Logout</button></form>
            </div>
        </div>
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        {{ $slot }}
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@stack('scripts')
</body>
</html>
