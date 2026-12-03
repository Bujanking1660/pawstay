@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
<div class="container">
    <div class="dashboard-hero mb-4">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="hero-eyebrow">Ringkasan hari ini</span>
                <h1 class="h2 fw-bold mb-2">Halo, {{ Auth::user()->name }}</h1>
                <p class="mb-3">Pantau kucing yang sedang dititipkan, paket layanan, dan jadwal keluarnya.</p>
                <div class="d-flex flex-wrap gap-2">
                    @if (Route::has('penitipan.create'))
                        <a href="{{ route('penitipan.create') }}" class="btn btn-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                            Tambah Penitipan
                        </a>
                    @endif
                    @if (Route::has('kucing.create'))
                        <a href="{{ route('kucing.create') }}" class="btn btn-outline-light" style="border-color: rgba(255,255,255,0.35);">
                            Daftarkan Kucing
                        </a>
                    @endif
                </div>
            </div>
            <img src="{{ asset('images/pawstay-mark.png') }}" alt="PawStay" class="dashboard-hero-logo d-none d-sm-block">
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <p class="stat-label">Kucing Sedang Dititipkan</p>
                        <p class="stat-value">{{ $sedangDititipkan }}</p>
                    </div>
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <circle cx="7" cy="8" r="2"></circle>
                            <circle cx="12" cy="6" r="2"></circle>
                            <circle cx="17" cy="8" r="2"></circle>
                            <path d="M12 11c-3 0-5 2-5 4.2 0 1.6 1.2 2.8 2.8 2.8h4.4c1.6 0 2.8-1.2 2.8-2.8C17 13 15 11 12 11Z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card is-orange">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <p class="stat-label">Penitipan Selesai</p>
                        <p class="stat-value">{{ $penitipanSelesai }}</p>
                    </div>
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="m8.5 12 2.5 2.5 4.5-5"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card is-soft">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <p class="stat-label">Total Pemilik</p>
                        <p class="stat-value">{{ $totalPemilik }}</p>
                    </div>
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19"></path>
                            <circle cx="10" cy="8" r="3"></circle>
                            <path d="M20 19v-1.5a3.5 3.5 0 0 0-2.6-3.4"></path>
                            <path d="M15.5 5.2a3 3 0 0 1 0 5.6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-3">
            <div>
                <span class="d-block">Penitipan Aktif</span>
                <small class="text-muted fw-normal">Jadwal keluar terdekat</small>
            </div>
            @if (Route::has('penitipan.index'))
                <a href="{{ route('penitipan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            @endif
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kucing</th>
                            <th>Pemilik</th>
                            <th>Paket</th>
                            <th>Tanggal Keluar</th>
                            <th class="text-end">Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penitipanAktif as $item)
                            <tr>
                                <td class="fw-bold">{{ $item->kucing->nama }}</td>
                                <td>{{ $item->kucing->pemilik->nama }}</td>
                                <td>
                                    <span class="badge badge-soft-teal">{{ $item->paketLayanan->nama }}</span>
                                </td>
                                <td class="tabular-nums">{{ $item->tanggal_keluar->format('d-m-Y') }}</td>
                                <td class="text-end fw-bold tabular-nums">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="18" rx="3"></rect>
                                            <path d="M8 2v4M16 2v4M3 10h18"></path>
                                        </svg>
                                        <p class="mb-0">Tidak ada penitipan aktif saat ini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
