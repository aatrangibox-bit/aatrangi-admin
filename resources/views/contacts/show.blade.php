@extends('layouts.office')

@section('title', $contact->name)
@section('kicker', 'Contact')
@section('heading', $contact->name)

@section('content')
<section class="house-slip" style="max-width:640px">
    <p>{{ $contact->email }} · {{ $contact->created_at?->format('d M Y, H:i') }}</p>
    <p style="white-space:pre-wrap">{{ $contact->message }}</p>
    <form method="post" action="{{ route('contacts.destroy', $contact) }}" data-ask="Fold this letter away?">
        @csrf
        @method('DELETE')
        <button class="btn-danger" type="submit">Fold away</button>
        <a class="btn" href="{{ route('contacts.index') }}">Back to the tray</a>
    </form>
</section>
@endsection
