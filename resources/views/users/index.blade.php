@extends('layouts.app')

@section('title', 'User Accounts')

@section('content')
<section class="page-heading split-heading">
    <div><span class="eyebrow">Internal access</span><h1>User accounts</h1><p>The store team is loaded directly from the users table through the User Eloquent model.</p></div>
    <div class="count-card"><small>Total users</small><strong>{{ $users->count() }}</strong><span><i></i> Database synced</span></div>
</section>

<section class="account-grid">
    @foreach ($users as $user)
        <article class="account-card">
            <div class="account-top"><span class="user-avatar">{{ strtoupper(substr($user->full_name, 0, 1)) }}</span><span class="status-pill"><i></i> Active</span></div>
            <small>User account</small>
            <h2>{{ $user->full_name }}</h2>
            <p>{{ '@' . $user->username }}</p>
            <div class="account-foot"><span>Database ID</span><strong>#{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</strong></div>
        </article>
    @endforeach
</section>
@endsection
