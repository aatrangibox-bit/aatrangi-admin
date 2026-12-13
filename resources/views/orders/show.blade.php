@extends('layouts.office')

@section('title', $order->id)
@section('kicker', 'Orders')
@section('heading', $order->id)

@section('content')
<div class="form-row">
    <section class="house-ticket">
        <p class="kicker">Door</p>
        <p>{{ $order->name }} · {{ $order->email }} · {{ $order->phone }}</p>
        <p>{{ $order->address }} {{ $order->address2 }}<br>{{ $order->city }} {{ $order->state }} {{ $order->pin }} · {{ $order->country }}</p>
        @if ($order->notes)<p>{{ $order->notes }}</p>@endif
        <p class="muted">{{ $order->shipping_method }} · {{ $order->payment_method }}</p>
    </section>
    <section class="house-slip">
        <p class="kicker">Move the slip</p>
        <form method="post" action="{{ route('orders.update', $order) }}">
            @csrf
            @method('PATCH')
            <label class="field">
                <span>Status</span>
                <select name="status">
                    @foreach (\App\Models\Order::STATUSES as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>
            <p><button class="btn-plum" type="submit">Stamp it</button></p>
        </form>
        <p>Subtotal {{ office_inr($order->subtotal) }} · ship {{ office_inr($order->shipping) }}</p>
        <p><strong>Total {{ office_inr($order->total) }}</strong></p>
    </section>
</div>
<table class="ledger" style="margin-top:1rem">
    <thead>
        <tr><th>Find</th><th>Qty</th><th>Line</th></tr>
    </thead>
    <tbody>
    @foreach ($order->items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->qty }} × {{ office_inr($item->price) }}</td>
            <td>{{ office_inr($item->line_total) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
