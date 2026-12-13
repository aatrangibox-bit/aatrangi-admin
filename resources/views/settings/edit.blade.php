@extends('layouts.office')

@section('title', 'Site settings')
@section('kicker', 'System')
@section('heading', 'Site settings')

@section('content')
<form method="post" action="{{ route('settings.update') }}" class="form-grid" novalidate>
    @csrf
    @method('PUT')
    <label class="field">
        <span>Ticker</span>
        <input name="announcement" value="{{ old('announcement', $meta['announcement']) }}" required>
    </label>
    <label class="field">
        <span>Tagline</span>
        <input name="tagline" value="{{ old('tagline', $meta['tagline']) }}" required>
    </label>
    <div class="form-row">
        <label class="field">
            <span>Free shipping at ₹</span>
            <input type="number" name="freeShippingAt" value="{{ old('freeShippingAt', $meta['freeShippingAt']) }}" required>
        </label>
        <label class="field">
            <span>Standard fee ₹</span>
            <input type="number" name="shippingFee" value="{{ old('shippingFee', $meta['shippingFee']) }}" required>
        </label>
    </div>
    <label class="field">
        <span>₹ per S$ (purse glasses)</span>
        <input type="number" name="inrPerSgd" value="{{ old('inrPerSgd', $meta['inrPerSgd']) }}" required>
    </label>
    <p class="muted">Catalog and packing slips stay in rupees. This only changes the shop ticker, free-ship line, and SGD glasses.</p>
    <button class="btn-plum" type="submit">Pin the rules</button>
</form>
@endsection
