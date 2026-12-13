@extends('layouts.office')

@section('title', $heading)
@section('kicker', $kicker)
@section('heading', $heading)

@section('content')
<p><a class="btn-plum" href="{{ route($prefix.'.create') }}">Pin a new one</a></p>
<table class="ledger">
    <thead>
        <tr><th>Id</th><th>Label</th><th>Sort</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($records as $record)
        <tr>
            <td>{{ $record->id }}</td>
            <td>{{ $record->label }}</td>
            <td>{{ $record->sort_order }}</td>
            <td class="actions">
                <a class="btn" href="{{ route($prefix.'.edit', $record->id) }}">Rewrite</a>
                <form method="post" action="{{ route($prefix.'.destroy', $record->id) }}" data-ask="Take this off the wall?">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger" type="submit">Remove</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">Nothing pinned yet.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
