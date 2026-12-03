@extends('layouts.app')

@section('title', 'Data Pemilik')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <span class="page-eyebrow">Manajemen Pelanggan</span>
            <h1 class="page-title">Data Pemilik</h1>
            <p class="page-subtitle">Daftar pemilik kucing yang terdaftar beserta kontak dan jumlah peliharaan.</p>
        </div>
        <a href="{{ route('pemilik.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"></path>
            </svg>
            Tambah Pemilik
        </a>
    </div>

    <div class="card">
        <div class="table-toolbar">
            <form method="GET" action="{{ route('pemilik.index') }}" class="row g-2 align-items-center">
                <div class="col-md-9">
                    <div class="search-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <input type="text" name="q" value="{{ $pencarian }}" class="form-control" placeholder="Cari nama, nomor HP, atau alamat...">
                    </div>
                </div>
                <div class="col-md-3 d-flex justify-content-md-end gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1 flex-md-grow-0">Cari</button>
                    @if ($pencarian)
                        <a href="{{ route('pemilik.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th class="text-center">Kucing</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pemilik as $item)
                            <tr>
                                <td class="text-muted tabular-nums">{{ $pemilik->firstItem() + $loop->index }}</td>
                                <td class="fw-bold">{{ $item->nama }}</td>
                                <td class="tabular-nums">{{ $item->no_hp }}</td>
                                <td class="text-muted">{{ $item->alamat }}</td>
                                <td class="text-center">
                                    <span class="badge badge-soft-teal tabular-nums">{{ $item->kucing_count }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('pemilik.edit', $item) }}" class="btn btn-action-edit">Ubah</a>

                                        @can('admin')
                                            <form action="{{ route('pemilik.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pemilik ini?')">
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
                                <td colspan="6">
                                    <div class="empty-state">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19"></path>
                                            <circle cx="10" cy="8" r="3"></circle>
                                            <path d="M20 19v-1.5a3.5 3.5 0 0 0-2.6-3.4"></path>
                                            <path d="M15.5 5.2a3 3 0 0 1 0 5.6"></path>
                                        </svg>
                                        <p class="mb-0">Belum ada data pemilik.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($pemilik->hasPages())
            <div class="card-footer-pagination">
                {{ $pemilik->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
