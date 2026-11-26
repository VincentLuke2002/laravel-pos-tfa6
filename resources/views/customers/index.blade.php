@extends('layouts.app')

@section('title', 'Customer Accounts')

@section('content')
<section class="page-hero list-heading">
    <div><span class="eyebrow">Accounts directory</span><h1>Customer Accounts</h1><p class="lead">A temporary customer directory powered by a PHP array in the controller.</p></div>
    <div class="record-count"><strong>{{ count($customers) }}</strong><span>Total customers</span></div>
</section>

<section class="table-card">
    <table>
        <thead><tr><th>Customer</th><th>Email address</th><th>Phone number</th><th>Status</th></tr></thead>
        <tbody>
        @foreach ($customers as $customer)
            <tr>
                <td><div class="person"><span class="avatar">{{ strtoupper(substr($customer['full_name'], 0, 1)) }}</span><div><strong>{{ $customer['full_name'] }}</strong><small>Customer account</small></div></div></td>
                <td><a class="email" href="mailto:{{ $customer['email'] }}">{{ $customer['email'] }}</a></td>
                <td>{{ $customer['phone'] }}</td>
                <td><span class="badge"><i></i> Active</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</section>
@endsection
