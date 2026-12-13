@extends('layouts.office')

@section('title', $vendor->exists ? $vendor->name : 'New vendor')
@section('kicker', 'Catalog')
@section('heading', $vendor->exists ? $vendor->name : 'New vendor')

@section('content')
<form method="post" action="{{ $vendor->exists ? route('vendors.update', $vendor) : route('vendors.store') }}" class="form-grid" novalidate>
    @csrf
    @if ($vendor->exists) @method('PUT') @endif
    <div class="form-row">
        <label class="field">
            <span>Slug</span>
            <input name="id" value="{{ old('id', $vendor->id) }}" {{ $vendor->exists ? 'readonly' : '' }} required>
        </label>
        <label class="field">
            <span>Name</span>
            <input name="name" value="{{ old('name', $vendor->name) }}" required>
        </label>
    </div>
    <label class="field">
        <span>Tagline</span>
        <input name="tagline" value="{{ old('tagline', $vendor->tagline) }}">
    </label>
    <div class="form-row">
        <label class="field">
            <span>City</span>
            <input name="city" value="{{ old('city', $vendor->city) }}">
        </label>
        <label class="field">
            <span>Since</span>
            <input name="since" value="{{ old('since', $vendor->since) }}">
        </label>
    </div>
    <label class="field">
        <span>Story</span>
        <textarea name="story">{{ old('story', $vendor->story) }}</textarea>
    </label>
    <label class="field">
        <span>Image</span>
        <input name="image" value="{{ old('image', $vendor->image) }}">
    </label>
    <label class="field">
        <span>Specialties (one a line)</span>
        <textarea name="specialties">{{ old('specialties', office_lines($vendor->specialties ?? [])) }}</textarea>
    </label>
    <label class="field">
        <span>Sort</span>
        <input type="number" name="sort_order" value="{{ old('sort_order', $vendor->sort_order ?? 0) }}">
    </label>
    <div class="actions">
        <button class="btn-plum" type="submit">Keep the room</button>
        <a class="btn" href="{{ route('vendors.index') }}">Back</a>
    </div>
</form>
@endsection
