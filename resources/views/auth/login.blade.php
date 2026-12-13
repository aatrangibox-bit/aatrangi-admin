<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · Aatrangi Admin</title>
    <link rel="stylesheet" href="{{ asset('css/office.css') }}">
</head>
<body>
<div class="auth">
    <div class="auth-card">
        <div class="auth-brand">Aatrangi Admin</div>
        <h1>Sign in</h1>
        <p class="muted">Use your staff account to manage the store.</p>
        @if ($errors->any())
            <div class="form-note form-note-error" style="margin-top:1rem">
                <span class="badge">Error</span>
                <p class="form-note-text">{{ $errors->first() }}</p>
            </div>
        @endif
        <form method="post" action="{{ route('login.store') }}" class="form-grid" style="margin-top:1.1rem" novalidate>
            @csrf
            <label class="field">
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email', 'admin@aatrangi.test') }}" class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
            </label>
            <label class="field">
                <span>Password</span>
                <input type="password" name="password" class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
            </label>
            <label class="checks">
                <input type="checkbox" name="remember" value="1"> Remember me
            </label>
            <button class="btn btn-block" type="submit">Sign in</button>
        </form>
    </div>
</div>
</body>
</html>
