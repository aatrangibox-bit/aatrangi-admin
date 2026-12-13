@extends('layouts.office')

@section('title', 'Users')
@section('kicker', 'Sales')
@section('heading', 'Users')

@section('content')
<div class="search-row">
    <form method="get">
        <input type="search" name="q" value="{{ $q }}" placeholder="Name or email">
        <button class="btn" type="submit">Look</button>
    </form>
    <a class="btn-plum" href="{{ route('customers.create') }}">Cut a key</a>
</div>
<table class="ledger">
    <thead>
        <tr><th>Name</th><th>Email</th><th>Slips</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($customers as $customer)
        <tr>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->orders_count }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('customers.show', $customer) }}">Open</a>
                <a class="btn" href="{{ route('customers.edit', $customer) }}">Rewrite</a>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">No house keys yet.</td></tr>
    @endforelse
    </tbody>
</table>
@include('partials.pager', ['paginator' => $customers])
@endsection
