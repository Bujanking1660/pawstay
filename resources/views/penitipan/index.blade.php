@extends('layouts.app')

@section('title', 'Data Penitipan')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <span class="page-eyebrow">Transaksi Penitipan</span>
            <h1 class="page-title">Data Penitipan</h1>
            <p class="page-subtitle">Pantau jadwal masuk, jadwal keluar, status, dan total biaya penitipan.</p>
        </div>
        <a href="{{ route('penitipan.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"></path>
            </svg>
            Tambah Penitipan
        </a>
    </div>

    <div class="card">
        <div class="table-toolbar">
            <form method="GET" action="{{ route('penitipan.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="search-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <input type="text" name="q" value="{{ $pencarian }}" class="form-control" placeholder="Cari nama kucing atau pemilik...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="dititipkan" @selected($status === 'dititipkan')>Dititipkan</option>
                        <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                        <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex justify-content-md-end gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1 flex-md-grow-0">Cari</button>
                    @if ($pencarian || $status)
                        <a href="{{ route('penitipan.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kucing</th>
                            <th>Pemilik</th>
                            <th>Paket</th>
                            <th>Tanggal Masuk</th>
                            <th>Tanggal Keluar</th>
                            <th class="text-end">Total Biaya</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penitipan as $item)
                            @php
                                $warnaBadge = match ($item->status) {
                                    'dititipkan' => 'badge-soft-teal',
                                    'selesai' => 'badge-soft-success',
                                    default => 'badge-soft-muted',
                                };
                            @endphp
                            <tr>
                                <td class="text-muted tabular-nums">{{ $penitipan->firstItem() + $loop->index }}</td>
                                <td class="fw-bold">{{ $item->kucing->nama }}</td>
                                <td>{{ $item->kucing->pemilik->nama }}</td>
                                <td>
                                    <span class="badge badge-soft-orange">{{ $item->paketLayanan->nama }}</span>
                                </td>
                                <td class="tabular-nums">{{ $item->tanggal_masuk->format('d-m-Y') }}</td>
                                <td class="tabular-nums">{{ $item->tanggal_keluar->format('d-m-Y') }}</td>
                                <td class="text-end fw-bold tabular-nums">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $warnaBadge }}">{{ ucfirst($item->status) }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('penitipan.edit', $item) }}" class="btn btn-action-edit">Ubah</a>

                                        @can('admin')
                                            <form action="{{ route('penitipan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data penitipan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-action-delete">Hapus</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="18" rx="3"></rect>
                                            <path d="M8 2v4M16 2v4M3 10h18"></path>
                                        </svg>
                                        <p class="mb-0">Belum ada data penitipan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($penitipan->hasPages())
            <div class="card-footer-pagination">
                {{ $penitipan->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
