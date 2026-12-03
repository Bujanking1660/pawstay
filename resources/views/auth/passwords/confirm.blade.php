@extends('layouts.auth')

@section('title', 'Konfirmasi Kata Sandi')

@section('content')
    <h1 class="auth-title">Konfirmasi Kata Sandi</h1>
    <p class="auth-subtitle">Silakan konfirmasi kata sandi Anda sebelum melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-4">
            <label for="password" class="form-label">Kata Sandi</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password" autofocus>

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <button type="submit" class="btn btn-auth">
            Konfirmasi Kata Sandi
        </button>

        @if (Route::has('password.request'))
            <div class="text-center mt-4">
                <a class="auth-link small" href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
            </div>
        @endif
    </form>
@endsection
