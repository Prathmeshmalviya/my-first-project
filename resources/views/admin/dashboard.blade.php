@extends('admin.layout')

@section('title', 'Overview')
@section('heading', 'Admin overview')

@section('content')
    <section class="admin-welcome-card" aria-labelledby="welcome-heading">
        <p class="admin-eyebrow">Foundation &amp; RBAC</p>
        <h2 id="welcome-heading">Welcome, {{ auth()->user()->name }}</h2>
        <p>Your administrator account is active with the {{ str(auth()->user()->roles->first()?->name ?? 'admin')->replace('_', ' ')->title() }} role.</p>
    </section>
    <section class="admin-info-grid" aria-label="Phase 1 status">
        <article class="admin-info-card">
            <span class="admin-card-label">Admin access</span>
            <strong>Protected</strong>
            <p>Sign-in is required for admin pages, and access is checked by role on the server.</p>
        </article>
        <article class="admin-info-card">
            <span class="admin-card-label">Activity records</span>
            <strong>Enabled</strong>
            <p>Successful administrator sign-ins and sign-outs are recorded for review.</p>
        </article>
        <article class="admin-info-card">
            <span class="admin-card-label">Brand defaults</span>
            <strong>G2G palette</strong>
            <p>Approved project colors are active for this admin area.</p>
        </article>
    </section>
@endsection
