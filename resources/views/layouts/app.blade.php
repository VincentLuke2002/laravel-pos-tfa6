<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A four-page Laravel point-of-sale foundation project.">
    <title>@yield('title', 'Home') | Northstar POS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="nav-shell">
            <a class="brand" href="{{ route('home') }}" aria-label="Northstar POS home">
                <span class="brand-mark">N</span>
                <span>Northstar <b>POS</b></span>
            </a>
            <nav aria-label="Main navigation">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                <a class="{{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customers</a>
                <a class="{{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Users</a>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        @yield('content')
    </main>

    <footer>
        <span>Northstar POS</span>
        <span>Laravel foundations · {{ date('Y') }}</span>
    </footer>
</body>
</html>
