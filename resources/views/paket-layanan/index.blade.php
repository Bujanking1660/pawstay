@extends('layouts.app')

@section('title', 'Data Paket Layanan')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <span class="page-eyebrow">Katalog Layanan</span>
            <h1 class="page-title">Data Paket Layanan</h1>
            <p class="page-subtitle">Atur paket penginapan kucing, tarif harian, dan fasilitas yang tersedia.</p>
        </div>
        <a href="{{ route('paket-layanan.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"></path>
            </svg>
            Tambah Paket
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Paket</th>
                            <th class="text-end">Harga per Hari</th>
                            <th>Fasilitas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paket as $item)
                            <tr>
                                <td class="text-muted tabular-nums">{{ $paket->firstItem() + $loop->index }}</td>
                                <td>
                                    <span class="badge badge-soft-teal">{{ $item->nama }}</span>
                                </td>
                                <td class="text-end fw-bold tabular-nums">Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}</td>
                                <td class="text-muted">{{ $item->fasilitas ?: '-' }}</td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('paket-layanan.edit', $item) }}" class="btn btn-action-edit">Ubah</a>

                                        <form action="{{ route('paket-layanan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus paket layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-action-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m7.5 4.27 9 5.15"></path>
                                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path>
                                            <path d="m3.3 7 8.7 5 8.7-5M12 22V12"></path>
                                        </svg>
                                        <p class="mb-0">Belum ada data paket layanan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($paket->hasPages())
            <div class="card-footer-pagination">
                {{ $paket->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
