@extends('layouts.office')

@section('title', 'Static pages')
@section('kicker', 'Content')
@section('heading', 'Static pages')

@section('content')
<p><a class="btn-plum" href="{{ route('static-pages.create') }}">Pin a note</a></p>
<table class="ledger">
    <thead>
        <tr><th>Note</th><th>Slug</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($pages as $page)
        <tr>
            <td>{{ $page->title }} {{ $page->is_published ? '' : '· in the drawer' }}</td>
            <td>{{ $page->slug }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('static-pages.edit', $page) }}">Rewrite</a>
                <form method="post" action="{{ route('static-pages.destroy', $page) }}" data-ask="Take this note off the wall?">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger" type="submit">Remove</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3">No notes on the wall.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
