<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') &middot; PawStay</title>

    <!-- Icons -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <main class="auth-shell">
        <div class="auth-card">
            <aside class="auth-brand">
                <div class="auth-brand-top">
                    <img src="{{ asset('images/pawstay-mark.png') }}" alt="PawStay" class="auth-logo">
                    <span class="brand-name">Paw<span>Stay</span></span>
                </div>

                <div class="auth-brand-content">
                    <h1>Titipkan kucing dengan tenang.</h1>
                    <p>Kelola pemilik, kucing, paket layanan, dan jadwal penitipan dalam satu dasbor yang rapi.</p>
                </div>

                <div class="auth-brand-footer">
                    Sistem Manajemen Penitipan Kucing
                </div>
            </aside>

            <section class="auth-panel">
                @include('partials.flash')
                @include('partials.errors')

                @yield('content')
            </section>
        </div>
    </main>
</body>
</html>
