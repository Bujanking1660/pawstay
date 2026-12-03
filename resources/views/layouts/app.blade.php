<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') &middot; @endif{{ config('app.name', 'PawStay') }}</title>

    <!-- Icons -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700,800" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app" class="app-shell">
        <nav class="navbar navbar-expand-md navbar-dark app-navbar sticky-top">
            <div class="container">
                <a class="navbar-brand" href="{{ auth()->check() ? route('home') : route('login') }}">
                    <img src="{{ asset('images/pawstay-mark.png') }}" alt="PawStay" class="brand-mark">
                    <span class="brand-name">Paw<span>Stay</span></span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Buka menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Menu utama -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Dasbor</a>
                            </li>

                            @if (Route::has('pemilik.index'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('pemilik.*') ? 'active' : '' }}" href="{{ route('pemilik.index') }}">Pemilik</a>
                                </li>
                            @endif

                            @if (Route::has('kucing.index'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('kucing.*') ? 'active' : '' }}" href="{{ route('kucing.index') }}">Kucing</a>
                                </li>
                            @endif

                            @can('admin')
                                @if (Route::has('paket-layanan.index'))
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('paket-layanan.*') ? 'active' : '' }}" href="{{ route('paket-layanan.index') }}">Paket</a>
                                    </li>
                                @endif
                            @endcan

                            @if (Route::has('penitipan.index'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penitipan.*') ? 'active' : '' }}" href="{{ route('penitipan.index') }}">Penitipan</a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <!-- Menu pengguna -->
                    <ul class="navbar-nav ms-auto align-items-md-center">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 30px; height: 30px; background: rgba(255, 255, 255, 0.16); font-size: 0.8rem; font-weight: 800;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <span>{{ Auth::user()->name }}</span>
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <li>
                                        <span class="dropdown-item-text text-muted small d-block">
                                            Masuk sebagai
                                            <strong class="d-block text-dark">{{ Auth::user()->role === 'admin' ? 'Admin' : 'Petugas' }}</strong>
                                        </span>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                           onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                            Keluar
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="app-main">
            <div class="container">
                @include('partials.flash')
                @auth
                    @include('partials.errors')
                @endauth
            </div>

            @yield('content')
        </main>

        <footer class="app-footer">
            <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>&copy; {{ date('Y') }} PawStay. Semua hak dilindungi.</span>
                <span>Sistem Manajemen Penitipan Kucing</span>
            </div>
        </footer>
    </div>
</body>
</html>
