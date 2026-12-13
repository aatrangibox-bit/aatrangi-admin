@extends('layouts.office')

@section('title', $static_page->exists ? $static_page->title : 'New page')
@section('kicker', 'Content')
@section('heading', $static_page->exists ? $static_page->title : 'New page')

@section('content')
<form method="post" action="{{ $static_page->exists ? route('static-pages.update', $static_page) : route('static-pages.store') }}" class="form-grid" novalidate>
    @csrf
    @if ($static_page->exists) @method('PUT') @endif
    <div class="form-row">
        <label class="field">
            <span>Slug</span>
            <input name="slug" value="{{ old('slug', $static_page->slug) }}" required>
        </label>
        <label class="field">
            <span>Title</span>
            <input name="title" value="{{ old('title', $static_page->title) }}" required>
        </label>
    </div>
    <label class="field">
        <span>Kicker</span>
        <input name="kicker" value="{{ old('kicker', $static_page->kicker) }}">
    </label>
    <label class="field">
        <span>Body</span>
        <textarea name="body" style="min-height:240px">{{ old('body', $static_page->body) }}</textarea>
    </label>
    <div class="form-row">
        <label class="field">
            <span>Sort</span>
            <input type="number" name="sort_order" value="{{ old('sort_order', $static_page->sort_order ?? 0) }}">
        </label>
        <label class="checks" style="align-self:end">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $static_page->is_published ?? true))>
            On the wall
        </label>
    </div>
    <div class="actions">
        <button class="btn-plum" type="submit">Keep the note</button>
        <a class="btn" href="{{ route('static-pages.index') }}">Back</a>
    </div>
</form>
@endsection
