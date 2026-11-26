@extends('layouts.app')

@section('title', 'User Accounts')

@section('content')
<section class="page-hero list-heading">
    <div><span class="eyebrow">Staff directory</span><h1>User Accounts</h1><p class="lead">The people who keep daily store operations moving.</p></div>
    <div class="record-count"><strong>{{ count($users) }}</strong><span>Team members</span></div>
</section>

<section class="user-grid">
    @foreach ($users as $user)
        <article class="user-card">
            <div class="user-top"><span class="avatar large">{{ strtoupper(substr($user['full_name'], 0, 1)) }}</span><span class="badge role">{{ $user['role'] }}</span></div>
            <h2>{{ $user['full_name'] }}</h2>
            <p>{{ '@' . $user['username'] }}</p>
            <div class="user-meta"><span>Account</span><strong>Active</strong></div>
        </article>
    @endforeach
</section>
@endsection
