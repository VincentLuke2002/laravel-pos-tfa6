@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Laravel POS foundations</span>
        <h1>A clear starting point for smarter store operations.</h1>
        <p class="lead">Explore a clean four-page point-of-sale foundation built with Laravel routes, controllers, Blade views, and structured PHP arrays.</p>
        <div class="actions">
            <a class="button" href="{{ route('customers.index') }}">View customers <span>→</span></a>
            <a class="button secondary" href="{{ route('users.index') }}">Meet the team</a>
        </div>
        <div class="hero-proof">
            <div><strong>4</strong><span>Connected pages</span></div>
            <div><strong>10</strong><span>Sample records</span></div>
            <div><strong>MVC</strong><span>Clean structure</span></div>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="glow"></div>
        <div class="terminal-card">
            <div class="terminal-dots"><i></i><i></i><i></i></div>
            <p><span>Route</span> /customers</p>
            <p><span>Controller</span> CustomerController</p>
            <p><span>View</span> customers.index</p>
            <div class="status"><i></i> Application ready</div>
        </div>
        <div class="float-card customers"><b>05</b><span>Customers</span></div>
        <div class="float-card users"><b>05</b><span>Staff users</span></div>
    </div>
</section>
@endsection
