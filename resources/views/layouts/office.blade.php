<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Aatrangi Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ asset('css/office.css') }}">
</head>
<body>
<div class="layout">
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo/mark.svg') }}" alt="">
            Aatrangi <span>Admin</span>
        </a>
        <button class="sidebar-toggle" type="button" id="sidebar-toggle" aria-label="Toggle menu">
            <i class="mdi mdi-menu"></i>
        </button>
        <form class="topbar-search" method="get" action="{{ route('products.index') }}">
            <input type="search" name="q" placeholder="Search products...">
        </form>
        <div class="topbar-end">
            <div class="topbar-user">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost btn-sm" type="submit">Logout</button>
            </form>
        </div>
    </header>

    <div class="shell">
        <aside class="sidebar" id="sidebar">
            <div class="menu-title">Menu</div>
            <a href="{{ route('dashboard') }}" class="{{ office_nav_active('dashboard') ? 'is-on' : '' }}"><i class="mdi mdi-view-dashboard-outline"></i> Dashboard</a>

            <div class="menu-title">Catalog</div>
            <a href="{{ route('products.index') }}" class="{{ office_nav_active('products') ? 'is-on' : '' }}"><i class="mdi mdi-package-variant"></i> Products</a>
            <a href="{{ route('categories.index') }}" class="{{ office_nav_active('categories') ? 'is-on' : '' }}"><i class="mdi mdi-shape-outline"></i> Categories</a>
            <a href="{{ route('gift-persons.index') }}" class="{{ office_nav_active('gift-persons') ? 'is-on' : '' }}"><i class="mdi mdi-account-heart-outline"></i> Gift persons</a>
            <a href="{{ route('occasions.index') }}" class="{{ office_nav_active('occasions') ? 'is-on' : '' }}"><i class="mdi mdi-calendar-star"></i> Occasions</a>
            <a href="{{ route('price-bands.index') }}" class="{{ office_nav_active('price-bands') ? 'is-on' : '' }}"><i class="mdi mdi-currency-inr"></i> Price bands</a>
            <a href="{{ route('vendors.index') }}" class="{{ office_nav_active('vendors') ? 'is-on' : '' }}"><i class="mdi mdi-storefront-outline"></i> Vendors</a>

            <div class="menu-title">Sales</div>
            <a href="{{ route('orders.index') }}" class="{{ office_nav_active('orders') ? 'is-on' : '' }}"><i class="mdi mdi-cart-outline"></i> Orders</a>
            <a href="{{ route('customers.index') }}" class="{{ office_nav_active('customers') ? 'is-on' : '' }}"><i class="mdi mdi-account-group-outline"></i> Users</a>

            <div class="menu-title">Content</div>
            <a href="{{ route('contacts.index') }}" class="{{ office_nav_active('contacts') ? 'is-on' : '' }}"><i class="mdi mdi-email-outline"></i> Contact queries</a>
            <a href="{{ route('static-pages.index') }}" class="{{ office_nav_active('static-pages') ? 'is-on' : '' }}"><i class="mdi mdi-file-document-outline"></i> Static pages</a>
            <a href="{{ route('email-templates.index') }}" class="{{ office_nav_active('email-templates') ? 'is-on' : '' }}"><i class="mdi mdi-email-edit-outline"></i> Email templates</a>

            <div class="menu-title">System</div>
            <a href="{{ route('settings.edit') }}" class="{{ office_nav_active('settings') ? 'is-on' : '' }}"><i class="mdi mdi-cog-outline"></i> Site settings</a>
        </aside>

        <main class="main">
            <header class="page-head">
                <div>
                    <p class="kicker">@yield('kicker', 'Overview')</p>
                    <h1>@yield('heading', 'Dashboard')</h1>
                </div>
                <div class="page-head-aside">@yield('tools')</div>
            </header>

            @if (session('noted'))
                <div class="form-note form-note-ok">
                    <span class="badge">Saved</span>
                    <p class="form-note-text">{{ session('noted') }}</p>
                </div>
            @endif
            @if ($errors->any())
                <div class="form-note form-note-error">
                    <span class="badge">Error</span>
                    <p class="form-note-text">{{ $errors->first() }}</p>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@include('partials.ask')
<script>
document.getElementById('sidebar-toggle')?.addEventListener('click', () => {
    document.body.classList.toggle('nav-open');
});
</script>
</body>
</html>
