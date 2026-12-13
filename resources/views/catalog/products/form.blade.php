@extends('layouts.office')

@section('title', $product->exists ? 'Edit product' : 'New product')
@section('kicker', 'Catalog')
@section('heading', $product->exists ? $product->name : 'New product')

@section('content')
<form method="post" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="form-grid" novalidate>
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="form-row">
        <label class="field">
            <span>Slug</span>
            <input name="id" value="{{ old('id', $product->id) }}" {{ $product->exists ? 'readonly' : '' }} required>
        </label>
        <label class="field">
            <span>Name</span>
            <input name="name" value="{{ old('name', $product->name) }}" required>
        </label>
    </div>
    <label class="field">
        <span>Short note</span>
        <input name="short_desc" value="{{ old('short_desc', $product->short_desc) }}">
    </label>
    <label class="field">
        <span>Dossier</span>
        <textarea name="description">{{ old('description', $product->description) }}</textarea>
    </label>
    <div class="form-row">
        <label class="field">
            <span>Price ₹</span>
            <input type="number" name="price" value="{{ old('price', $product->price ?? 0) }}" required>
        </label>
        <label class="field">
            <span>Was ₹</span>
            <input type="number" name="original_price" value="{{ old('original_price', $product->original_price ?? $product->price ?? 0) }}" required>
        </label>
    </div>
    <div class="form-row">
        <label class="field">
            <span>Badge</span>
            <input name="badge" value="{{ old('badge', $product->badge) }}">
        </label>
        <label class="field">
            <span>Keeper</span>
            <select name="vendor_id">
                <option value="">House shelf</option>
                @foreach ($vendors as $vendor)
                    <option value="{{ $vendor->id }}" @selected(old('vendor_id', $product->vendor_id) === $vendor->id)>{{ $vendor->name }}</option>
                @endforeach
            </select>
        </label>
    </div>
    <label class="field">
        <span>Polaroid</span>
        <input name="image" value="{{ old('image', $product->image) }}">
    </label>
    <label class="field">
        <span>Gallery (one URL a line)</span>
        <textarea name="gallery">{{ old('gallery', office_lines($product->gallery ?? [])) }}</textarea>
    </label>
    <label class="field">
        <span>Tags</span>
        <textarea name="tags">{{ old('tags', office_lines($product->tags ?? [])) }}</textarea>
    </label>
    <label class="field">
        <span>Packing-list features</span>
        <textarea name="features">{{ old('features', office_lines($product->features ?? [])) }}</textarea>
    </label>
    <label class="field">
        <span>Perfect for</span>
        <textarea name="perfect_for">{{ old('perfect_for', office_lines($product->perfect_for ?? [])) }}</textarea>
    </label>
    <div class="field">
        <span>Rooms</span>
        <div class="checks">
            @foreach ($categories as $category)
                <label><input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, old('categories', $product->categories ?? []), true))> {{ $category->label }}</label>
            @endforeach
        </div>
    </div>
    <div class="field">
        <span>For who</span>
        <div class="checks">
            @foreach ($people as $person)
                <label><input type="checkbox" name="for_who[]" value="{{ $person->id }}" @checked(in_array($person->id, old('for_who', $product->for_who ?? []), true))> {{ $person->label }}</label>
            @endforeach
        </div>
    </div>
    <div class="field">
        <span>Occasions</span>
        <div class="checks">
            @foreach ($occasions as $occasion)
                <label><input type="checkbox" name="occasions[]" value="{{ $occasion->id }}" @checked(in_array($occasion->id, old('occasions', $product->occasions ?? []), true))> {{ $occasion->label }}</label>
            @endforeach
        </div>
    </div>
    <label class="field">
        <span>Specs JSON</span>
        <textarea name="specs">{{ old('specs', $product->specs ? json_encode($product->specs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : "{\n}") }}</textarea>
    </label>
    <div class="actions">
        <button class="btn-plum" type="submit">{{ $product->exists ? 'Keep this rewrite' : 'Put it on the stall' }}</button>
        <a class="btn" href="{{ route('products.index') }}">Back to the stall</a>
    </div>
</form>
@endsection
