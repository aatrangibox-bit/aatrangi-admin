@extends('layouts.office')

@section('title', 'Vendors')
@section('kicker', 'Catalog')
@section('heading', 'Vendors')

@section('content')
<p><a class="btn-plum" href="{{ route('vendors.create') }}">Invite a keeper</a></p>
<table class="ledger">
    <thead>
        <tr><th>Keeper</th><th>City</th><th>Finds</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($vendors as $vendor)
        <tr>
            <td>
                <strong>{{ $vendor->name }}</strong><br>
                <span class="muted">{{ $vendor->id }}</span>
            </td>
            <td>{{ $vendor->city }}</td>
            <td>{{ $vendor->products_count }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('vendors.edit', $vendor) }}">Rewrite</a>
                <form method="post" action="{{ route('vendors.destroy', $vendor) }}" data-ask="Empty this keeper’s room?">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger" type="submit">Remove</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">No keepers yet.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
