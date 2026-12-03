@extends('layouts.auth')

@section('title', 'Atur Ulang Kata Sandi')

@section('content')
    <h1 class="auth-title">Lupa Kata Sandi</h1>
    <p class="auth-subtitle">Masukkan alamat email akun Anda untuk menerima tautan atur ulang kata sandi.</p>

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email" autofocus>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <button type="submit" class="btn btn-auth">
            Kirim Tautan Atur Ulang
        </button>

        <div class="text-center mt-4">
            <a class="auth-link small" href="{{ route('login') }}">&larr; Kembali ke halaman masuk</a>
        </div>
    </form>
@endsection
