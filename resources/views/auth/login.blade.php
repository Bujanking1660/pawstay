@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="auth-title">Masuk</h1>
    <p class="auth-subtitle">Selamat datang kembali. Silakan masuk untuk mengelola penitipan.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email" autofocus>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password">

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Ingat Saya</label>
        </div>

        <button type="submit" class="btn btn-auth">Masuk</button>
    </form>

    <div class="auth-divider">Akun Demo</div>

    <div class="auth-hint">
        <div class="d-flex justify-content-between align-items-center small mb-1">
            <span class="fw-bold text-dark">Admin</span>
            <span class="text-muted">admin@pawstay.test &middot; password</span>
        </div>
        <div class="d-flex justify-content-between align-items-center small">
            <span class="fw-bold text-dark">Petugas</span>
            <span class="text-muted">petugas@pawstay.test &middot; password</span>
        </div>
    </div>
@endsection
