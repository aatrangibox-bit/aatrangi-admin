@extends('layouts.office')

@section('title', $customer->name)
@section('kicker', 'Users')
@section('heading', $customer->name)

@section('content')
<p>{{ $customer->email }} · {{ $customer->phone ?: 'no phone' }}</p>
<p class="actions">
    <a class="btn" href="{{ route('customers.edit', $customer) }}">Rewrite nameplate</a>
    <form method="post" action="{{ route('customers.destroy', $customer) }}" data-ask="Take this key off the board?">
        @csrf
        @method('DELETE')
        <button class="btn-danger" type="submit">Remove</button>
    </form>
</p>
<div class="form-row" style="margin-top:1rem">
    <section>
        <p class="kicker">Doors</p>
        @forelse ($customer->addresses as $address)
            <p class="house-ticket" style="margin-bottom:0.6rem">
                <strong>{{ $address->label }}</strong> {{ $address->is_default ? '· first knock' : '' }}<br>
                {{ $address->name }} · {{ $address->address }}, {{ $address->city }} {{ $address->pin }}
            </p>
        @empty
            <p class="muted">No doors pinned.</p>
        @endforelse
    </section>
    <section>
        <p class="kicker">Slips</p>
        @forelse ($customer->orders as $order)
            <p><a href="{{ route('orders.show', $order) }}">{{ $order->id }}</a> · {{ office_inr($order->total) }} · {{ $order->status }}</p>
        @empty
            <p class="muted">No packing slips.</p>
        @endforelse
    </section>
</div>
@endsection
