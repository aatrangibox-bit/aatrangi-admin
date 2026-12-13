@extends('layouts.office')

@section('title', $customer->exists ? $customer->name : 'New user')
@section('kicker', 'Sales')
@section('heading', $customer->exists ? $customer->name : 'New user')

@section('content')
<form method="post" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" class="form-grid" novalidate>
    @csrf
    @if ($customer->exists) @method('PUT') @endif
    <label class="field">
        <span>Name</span>
        <input name="name" value="{{ old('name', $customer->name) }}" required>
    </label>
    <label class="field">
        <span>Email</span>
        <input type="email" name="email" value="{{ old('email', $customer->email) }}" required>
    </label>
    <label class="field">
        <span>Phone</span>
        <input name="phone" value="{{ old('phone', $customer->phone) }}">
    </label>
    <label class="field">
        <span>{{ $customer->exists ? 'New key (leave blank to keep)' : 'Key' }}</span>
        <input type="password" name="password" {{ $customer->exists ? '' : 'required' }}>
    </label>
    <div class="actions">
        <button class="btn-plum" type="submit">Keep the nameplate</button>
        <a class="btn" href="{{ route('customers.index') }}">Back</a>
    </div>
</form>
@endsection
