@extends('layouts.app')

@section('title', 'Overview')

@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Database-backed POS foundation</span>
        <h1>Your store data,<br><em>finally connected.</em></h1>
        <p>Mosaic POS replaces temporary arrays with migrations, seed data, and Eloquent models so every account page reads from one dependable source.</p>
        <div class="actions">
            <a class="button primary" href="{{ route('customers.index') }}">Explore customers <span>→</span></a>
            <a class="button quiet" href="{{ route('about') }}">See how it works</a>
        </div>
    </div>
    <div class="hero-visual" aria-label="Eloquent data flow illustration">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="data-core"><span>DB</span><strong>SQLite</strong><small>Single source of truth</small></div>
        <div class="data-node node-a"><b>01</b><span>Migrations</span></div>
        <div class="data-node node-b"><b>02</b><span>Seeder</span></div>
        <div class="data-node node-c"><b>03</b><span>Eloquent</span></div>
    </div>
</section>

<section class="metric-grid" aria-label="Database summary">
    <article><span class="metric-icon coral">C</span><div><small>Customer records</small><strong>{{ $customerCount }}</strong><p>Retrieved from the customers table</p></div></article>
    <article><span class="metric-icon violet">U</span><div><small>User accounts</small><strong>{{ $userCount }}</strong><p>Retrieved from the users table</p></div></article>
    <article><span class="metric-icon mint">✓</span><div><small>Data source</small><strong>Live</strong><p>Powered by Eloquent ORM</p></div></article>
</section>
@endsection
