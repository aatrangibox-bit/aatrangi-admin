@extends('layouts.office')

@section('title', 'Contact queries')
@section('kicker', 'Content')
@section('heading', 'Contact queries')

@section('content')
<table class="ledger">
    <thead>
        <tr><th>From</th><th>Note</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($letters as $letter)
        <tr>
            <td>{{ $letter->name }}<br><span class="muted">{{ $letter->email }}</span></td>
            <td>{{ \Illuminate\Support\Str::limit($letter->message, 90) }}</td>
            <td><a class="btn" href="{{ route('contacts.show', $letter) }}">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="3">The letter tray is empty.</td></tr>
    @endforelse
    </tbody>
</table>
@include('partials.pager', ['paginator' => $letters])
@endsection
