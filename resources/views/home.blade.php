@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <h1 class="h4 mb-3">Dasbor</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Kucing Sedang Dititipkan</p>
                    <p class="display-6 mb-0">{{ $sedangDititipkan }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-success h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Penitipan Selesai</p>
                    <p class="display-6 mb-0">{{ $penitipanSelesai }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-secondary h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Pemilik</p>
                    <p class="display-6 mb-0">{{ $totalPemilik }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Penitipan Aktif (Jadwal Keluar Terdekat)</span>
            @if (Route::has('penitipan.index'))
                <a href="{{ route('penitipan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            @endif
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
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
                                <td>{{ $item->kucing->nama }}</td>
                                <td>{{ $item->kucing->pemilik->nama }}</td>
                                <td>{{ $item->paketLayanan->nama }}</td>
                                <td>{{ $item->tanggal_keluar->format('d-m-Y') }}</td>
                                <td class="text-end">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Tidak ada penitipan aktif saat ini.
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
