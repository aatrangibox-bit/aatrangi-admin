@extends('layouts.office')

@section('title', $record->exists ? $record->label : $heading)
@section('kicker', $kicker)
@section('heading', $record->exists ? $record->label : 'New '.$heading)

@section('content')
<form method="post" action="{{ $record->exists ? route($prefix.'.update', $record->id) : route($prefix.'.store') }}" class="form-grid" novalidate>
    @csrf
    @if ($record->exists) @method('PUT') @endif
    <div class="form-row">
        <label class="field">
            <span>Slug</span>
            <input name="id" value="{{ old('id', $record->id) }}" {{ $record->exists ? 'readonly' : '' }} required>
        </label>
        <label class="field">
            <span>Label</span>
            <input name="label" value="{{ old('label', $record->label) }}" required>
        </label>
    </div>
    @foreach ($fields as $field)
        @if ($field['type'] === 'checkbox')
            <label class="checks">
                <input type="checkbox" name="{{ $field['name'] }}" value="1" @checked(old($field['name'], $record->{$field['name']}))>
                {{ $field['label'] }}
            </label>
        @elseif ($field['type'] === 'textarea')
            <label class="field">
                <span>{{ $field['label'] }}</span>
                <textarea name="{{ $field['name'] }}">{{ old($field['name'], $record->{$field['name']}) }}</textarea>
            </label>
        @else
            <label class="field">
                <span>{{ $field['label'] }}</span>
                <input type="{{ $field['type'] === 'number' ? 'number' : 'text' }}" name="{{ $field['name'] }}" value="{{ old($field['name'], $record->{$field['name']}) }}">
            </label>
        @endif
    @endforeach
    <label class="field">
        <span>Sort</span>
        <input type="number" name="sort_order" value="{{ old('sort_order', $record->sort_order ?? 0) }}">
    </label>
    <div class="actions">
        <button class="btn-plum" type="submit">Keep it</button>
        <a class="btn" href="{{ route($prefix.'.index') }}">Back</a>
    </div>
</form>
@endsection
