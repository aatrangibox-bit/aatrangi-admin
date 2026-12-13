@extends('layouts.office')

@section('title', 'Products')
@section('kicker', 'Catalog')
@section('heading', 'Products')

@section('content')
<div class="search-row">
    <form method="get">
        <input type="search" name="q" value="{{ $q }}" placeholder="Look for a find">
        <button class="btn" type="submit">Look</button>
    </form>
    <a class="btn-plum" href="{{ route('products.create') }}">Pin a new find</a>
</div>
<table class="ledger">
    <thead>
        <tr><th></th><th>Find</th><th>Keeper</th><th>Purse</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($products as $product)
        <tr>
            <td>@if ($product->image)<img src="{{ $product->image }}" alt="">@endif</td>
            <td>
                <strong>{{ $product->name }}</strong><br>
                <span class="muted">{{ $product->id }}</span>
                @if ($product->badge)<br><span class="stamp">{{ $product->badge }}</span>@endif
            </td>
            <td>{{ $product->vendor?->name ?? '—' }}</td>
            <td>{{ office_inr($product->price) }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('products.edit', $product) }}">Rewrite</a>
                <form method="post" action="{{ route('products.destroy', $product) }}" data-ask="Take this find off the stall?">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger" type="submit">Remove</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">The stall is empty.</td></tr>
    @endforelse
    </tbody>
</table>
@include('partials.pager', ['paginator' => $products])
@endsection
