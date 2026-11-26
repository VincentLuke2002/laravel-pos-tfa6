<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mosaic POS, a database-backed Laravel point-of-sale foundation.">
    <title>@yield('title', 'Dashboard') | Mosaic POS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('home') }}" aria-label="Mosaic POS home">
            <span class="brand-mark"><i></i><i></i><i></i><i></i></span>
            <span><strong>Mosaic</strong><small>Point of Sale</small></span>
        </a>

        <p class="nav-label">Workspace</p>
        <nav aria-label="Main navigation">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><span>⌂</span> Overview</a>
            <a class="{{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}"><span>◎</span> Customers</a>
            <a class="{{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><span>◇</span> User accounts</a>
            <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"><span>i</span> About</a>
        </nav>

        <div class="database-card">
            <span class="database-icon">DB</span>
            <div><strong>SQLite connected</strong><small>Eloquent data layer</small></div>
            <i></i>
        </div>
    </aside>

    <div class="workspace">
        <header class="topbar">
            <div><span class="topbar-dot"></span> Database workspace</div>
            <span>Laravel 13</span>
        </header>

        <main>@yield('content')</main>

        <footer><span>Mosaic POS</span><span>From arrays to Eloquent · {{ date('Y') }}</span></footer>
    </div>
</div>
</body>
</html>
