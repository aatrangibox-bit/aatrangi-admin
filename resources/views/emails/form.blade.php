@extends('layouts.office')

@section('title', $email_template->exists ? $email_template->name : 'New template')
@section('kicker', 'Content')
@section('heading', $email_template->exists ? $email_template->name : 'New template')

@section('content')
<form method="post" action="{{ $email_template->exists ? route('email-templates.update', $email_template) : route('email-templates.store') }}" class="form-grid" novalidate>
    @csrf
    @if ($email_template->exists) @method('PUT') @endif
    <div class="form-row">
        <label class="field">
            <span>Slug</span>
            <input name="slug" value="{{ old('slug', $email_template->slug) }}" required>
        </label>
        <label class="field">
            <span>Name</span>
            <input name="name" value="{{ old('name', $email_template->name) }}" required>
        </label>
    </div>
    <label class="field">
        <span>Subject</span>
        <input name="subject" value="{{ old('subject', $email_template->subject) }}" required>
    </label>
    <label class="field">
        <span>Body</span>
        <textarea name="body" style="min-height:220px">{{ old('body', $email_template->body) }}</textarea>
    </label>
    <label class="checks">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $email_template->is_active ?? true))>
        This letter is awake
    </label>
    <div class="actions">
        <button class="btn-plum" type="submit">Keep in the drawer</button>
        <a class="btn" href="{{ route('email-templates.index') }}">Back</a>
    </div>
</form>
@endsection
