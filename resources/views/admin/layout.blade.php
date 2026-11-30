<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · G2G Tech Hub</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @php($colors = config('branding.colors'))
    <style>
        :root {
            --g2g-primary: {{ $colors['primary_color'] }};
            --g2g-primary-dark: {{ $colors['primary_dark_color'] }};
            --g2g-secondary: {{ $colors['secondary_color'] }};
            --g2g-accent: {{ $colors['accent_color'] }};
            --g2g-accent-hover: {{ $colors['accent_hover_color'] }};
            --g2g-header-bg: {{ $colors['header_bg_color'] }};
            --g2g-header-text: {{ $colors['header_text_color'] }};
            --g2g-footer-bg: {{ $colors['footer_bg_color'] }};
            --g2g-footer-text: {{ $colors['footer_text_color'] }};
            --g2g-body-bg: {{ $colors['body_bg_color'] }};
            --g2g-surface-alt: {{ $colors['surface_alt_color'] }};
            --g2g-heading: {{ $colors['heading_color'] }};
            --g2g-body-text: {{ $colors['body_text_color'] }};
        }
    </style>
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Admin navigation">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <img
                src="{{ asset('storage/' . config('branding.fallback_logo')) }}"
                alt="G2G Tech Hub logo"
                onerror="this.hidden = true; this.nextElementSibling.hidden = false;"
            >
            <span class="admin-brand-wordmark" hidden>G2G <span>Tech Hub</span></span>
        </a>
        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Overview</a>
            @if (auth()->user()->hasAnyRole(\App\Models\Role::SUPER_ADMIN, \App\Models\Role::EDITOR))
                <a href="{{ route('admin.homepage-sections.index') }}" @if (request()->routeIs('admin.homepage-sections.*')) aria-current="page" @endif>Homepage sections</a>
                <a href="{{ route('admin.content-items.index', 'about') }}" @if (request()->routeIs('admin.content-items.*') && request()->route('type') === 'about') aria-current="page" @endif>About content</a>
                <a href="{{ route('admin.content-items.index', 'about-pillars') }}" @if (request()->routeIs('admin.content-items.*') && request()->route('type') === 'about-pillars') aria-current="page" @endif>About differentiators</a>
                <a href="{{ route('admin.content-items.index', 'capabilities') }}" @if (request()->routeIs('admin.content-items.*') && request()->route('type') === 'capabilities') aria-current="page" @endif>Capabilities</a>
                <a href="{{ route('admin.content-items.index', 'services') }}" @if (request()->routeIs('admin.content-items.*') && request()->route('type') === 'services') aria-current="page" @endif>Services</a>
                <a href="{{ route('admin.content-items.index', 'why-us') }}" @if (request()->routeIs('admin.content-items.*') && request()->route('type') === 'why-us') aria-current="page" @endif>Why Us</a>
                <a href="{{ route('admin.content-items.index', 'process') }}" @if (request()->routeIs('admin.content-items.*') && request()->route('type') === 'process') aria-current="page" @endif>Process steps</a>
                <a href="{{ route('admin.content-items.index', 'faqs') }}" @if (request()->routeIs('admin.content-items.*') && request()->route('type') === 'faqs') aria-current="page" @endif>FAQs</a>
                <a href="{{ route('admin.menus.index') }}" @if (request()->routeIs('admin.menus.*')) aria-current="page" @endif>Menus</a>
            @endif
            @if (auth()->user()->hasRole(\App\Models\Role::SUPER_ADMIN))
                <a href="{{ route('admin.activity-logs.index') }}" @if (request()->routeIs('admin.activity-logs.*')) aria-current="page" @endif>Activity logs</a>
            @endif
        </nav>
        <div class="admin-sidebar-footer">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="admin-nav-button" type="submit">Log out</button>
            </form>
        </div>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <p class="admin-eyebrow">Goregaon to Global</p>
                <h1>@yield('heading', 'Admin overview')</h1>
            </div>
            <span class="admin-role">{{ str(auth()->user()->roles->first()?->name ?? 'admin')->replace('_', ' ')->title() }}</span>
        </header>
        <div class="admin-content">
            @if (session('status'))
                <p class="admin-alert admin-alert-success" role="status">{{ session('status') }}</p>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
