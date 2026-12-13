@extends('layouts.office')

@section('title', 'Orders')
@section('kicker', 'Sales')
@section('heading', 'Orders')

@section('content')
<form class="search-row" method="get">
    <input type="search" name="q" value="{{ $q }}" placeholder="AAT- or email">
    <select name="status">
        <option value="">Any room</option>
        @foreach ($statuses as $item)
            <option value="{{ $item }}" @selected($status === $item)>{{ $item }}</option>
        @endforeach
    </select>
    <button class="btn" type="submit">Look</button>
</form>
<table class="ledger">
    <thead>
        <tr><th>Slip</th><th>Name</th><th>Total</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($orders as $order)
        <tr>
            <td>{{ $order->id }}<br><span class="muted">{{ $order->created_at?->format('d M Y') }}</span></td>
            <td>{{ $order->name }}<br><span class="muted">{{ $order->email }}</span></td>
            <td>{{ office_inr($order->total) }}</td>
            <td><span class="stamp">{{ $order->status }}</span></td>
            <td><a class="btn" href="{{ route('orders.show', $order) }}">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="5">No packing slips yet.</td></tr>
    @endforelse
    </tbody>
</table>
@include('partials.pager', ['paginator' => $orders])
@endsection
