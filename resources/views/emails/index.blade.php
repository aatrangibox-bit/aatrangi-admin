@extends('layouts.office')

@section('title', 'Email templates')
@section('kicker', 'Content')
@section('heading', 'Email templates')

@section('content')
<p><a class="btn-plum" href="{{ route('email-templates.create') }}">Write a letter</a></p>
<table class="ledger">
    <thead>
        <tr><th>Name</th><th>Subject</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($templates as $template)
        <tr>
            <td>{{ $template->name }}<br><span class="muted">{{ $template->slug }} {{ $template->is_active ? '' : '· asleep' }}</span></td>
            <td>{{ $template->subject }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('email-templates.edit', $template) }}">Rewrite</a>
                <form method="post" action="{{ route('email-templates.destroy', $template) }}" data-ask="Take this letter out of the drawer?">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger" type="submit">Remove</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3">The drawer is empty.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
