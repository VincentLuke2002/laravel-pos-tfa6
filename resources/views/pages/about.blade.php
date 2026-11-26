@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="page-hero compact">
    <span class="eyebrow">About the project</span>
    <h1>Four pages. One clean Laravel foundation.</h1>
    <p class="lead">Northstar POS demonstrates how a route, controller, and Blade view work together before a database is introduced.</p>
</section>

<section class="feature-grid">
    <article class="feature-card"><span class="number">01</span><h2>Routes guide requests</h2><p>Each URL in <code>routes/web.php</code> points to the correct controller method.</p></article>
    <article class="feature-card"><span class="number">02</span><h2>Controllers prepare data</h2><p>Customer and user records live in clear temporary PHP arrays.</p></article>
    <article class="feature-card"><span class="number">03</span><h2>Blade renders pages</h2><p>Shared layouts reduce duplication while <code>@@foreach</code> displays each record.</p></article>
</section>

<section class="workflow">
    <div><span>1</span><strong>Browser request</strong></div><i>→</i><div><span>2</span><strong>Laravel route</strong></div><i>→</i><div><span>3</span><strong>Controller</strong></div><i>→</i><div><span>4</span><strong>Blade view</strong></div>
</section>
@endsection
