@extends('layouts.app')

@section('title', 'Customer Accounts')

@section('content')
<section class="page-heading split-heading">
    <div><span class="eyebrow">Account directory</span><h1>Customer accounts</h1><p>Every record below is retrieved from the customers table through the Customer Eloquent model.</p></div>
    <div class="count-card"><small>Total customers</small><strong>{{ $customers->count() }}</strong><span><i></i> Database synced</span></div>
</section>

<section class="data-panel">
    <div class="panel-bar"><strong>Customer directory</strong><span>{{ $customers->count() }} records</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Customer</th><th>Email address</th><th>Phone number</th><th>Record status</th></tr></thead>
            <tbody>
            @foreach ($customers as $customer)
                <tr>
                    <td><div class="identity"><span>{{ strtoupper(substr($customer->full_name, 0, 1)) }}</span><div><strong>{{ $customer->full_name }}</strong><small>ID {{ str_pad($customer->id, 3, '0', STR_PAD_LEFT) }}</small></div></div></td>
                    <td><a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></td>
                    <td>{{ $customer->phone }}</td>
                    <td><span class="status-pill"><i></i> Active</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
