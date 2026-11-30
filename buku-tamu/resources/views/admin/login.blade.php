@extends('layouts.public')

@section('title', 'Masuk Admin')

@section('content')
<div class="login-wrap">
    <section class="login-card">
        <a class="back-link" href="{{ route('guestbook.index') }}">← Kembali ke buku tamu</a>
        <span class="eyebrow"><span class="status-dot"></span> AREA ADMIN</span>
        <h1>Masuk admin</h1>
        <p>Gunakan akun admin untuk mengelola data kunjungan.</p>
        @if ($errors->any())
            <div class="notice notice-error" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="post" action="{{ route('admin.login.store') }}" class="stack-form">
            @csrf
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <button class="button button-primary button-submit" type="submit">Masuk ke dashboard <span aria-hidden="true">→</span></button>
        </form>
    </section>
</div>
@endsection
