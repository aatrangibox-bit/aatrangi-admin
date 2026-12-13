@extends('layouts.office')

@section('title', 'Dashboard')
@section('kicker', 'Overview')
@section('heading', 'Dashboard')

@section('content')
<div class="stat-grid">
    <a class="stat" href="{{ route('products.index') }}"><b>{{ $counts['finds'] }}</b><span>Products</span></a>
    <a class="stat" href="{{ route('vendors.index') }}"><b>{{ $counts['keepers'] }}</b><span>Vendors</span></a>
    <a class="stat" href="{{ route('orders.index') }}"><b>{{ $counts['slips'] }}</b><span>Orders</span></a>
    <a class="stat" href="{{ route('customers.index') }}"><b>{{ $counts['keys'] }}</b><span>Users</span></a>
    <a class="stat" href="{{ route('contacts.index') }}"><b>{{ $counts['letters'] }}</b><span>Contact queries</span></a>
    <a class="stat" href="{{ route('static-pages.index') }}"><b>{{ $counts['notes'] }}</b><span>Static pages</span></a>
    <a class="stat" href="{{ route('email-templates.index') }}"><b>{{ $counts['post'] }}</b><span>Email templates</span></a>
</div>

<div class="form-row">
    <section class="card">
        <h2>Recent orders</h2>
        @forelse ($recentOrders as $order)
            <p><a href="{{ route('orders.show', $order) }}">{{ $order->id }}</a> · {{ office_inr($order->total) }} · <span class="badge">{{ $order->status }}</span></p>
        @empty
            <p class="muted">No orders yet.</p>
        @endforelse
    </section>
    <section class="card">
        <h2>Store settings</h2>
        <p>{{ $meta['announcement'] }}</p>
        <p class="muted">Free shipping at {{ office_inr($meta['freeShippingAt']) }} · fee {{ office_inr($meta['shippingFee']) }} · ₹{{ $meta['inrPerSgd'] }} = S$1</p>
        <a class="btn btn-sm" href="{{ route('settings.edit') }}">Edit settings</a>
    </section>
</div>
@endsection
