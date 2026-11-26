@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="page-heading about-heading">
    <span class="eyebrow">About Mosaic</span>
    <h1>One clean path from schema to screen.</h1>
    <p>This Laravel POS demonstrates how migrations, seeders, Eloquent models, controllers, and Blade views work together around a real SQLite database.</p>
</section>

<section class="pipeline">
    <article><span>01</span><small>Structure</small><h2>Migrations</h2><p>Version-controlled PHP files define the customer and user tables.</p></article>
    <i>→</i>
    <article><span>02</span><small>Sample data</small><h2>Seeder</h2><p>Repeatable records make the application ready after one command.</p></article>
    <i>→</i>
    <article><span>03</span><small>Data access</small><h2>Eloquent</h2><p>Models retrieve records as expressive Laravel objects.</p></article>
    <i>→</i>
    <article><span>04</span><small>Presentation</small><h2>Blade</h2><p>Views loop through model collections to render each account.</p></article>
</section>

<section class="developer-strip">
    <div class="developer-mark">VL</div>
    <div><span class="eyebrow">Developer</span><h2>Vincent Luke Elpedez</h2><p>IT0049 Web System Technologies · TC36</p></div>
    <div class="tech-list"><span>Laravel 13</span><span>Eloquent ORM</span><span>SQLite</span><span>Blade</span></div>
</section>
@endsection
