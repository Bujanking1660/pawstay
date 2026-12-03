@extends('layouts.app')

@section('title', 'Data Kucing')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <span class="page-eyebrow">Data Hewan</span>
            <h1 class="page-title">Data Kucing</h1>
            <p class="page-subtitle">Informasi kucing terdaftar, ras, umur, dan catatan kesehatan.</p>
        </div>
        <a href="{{ route('kucing.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"></path>
            </svg>
            Tambah Kucing
        </a>
    </div>

    <div class="card">
        <div class="table-toolbar">
            <form method="GET" action="{{ route('kucing.index') }}" class="row g-2 align-items-center">
                <div class="col-md-9">
                    <div class="search-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <input type="text" name="q" value="{{ $pencarian }}" class="form-control" placeholder="Cari nama kucing, ras, atau nama pemilik...">
                    </div>
                </div>
                <div class="col-md-3 d-flex justify-content-md-end gap-2">
                    <button type="submit" class="btn btn-outline-primary flex-grow-1 flex-md-grow-0">Cari</button>
                    @if ($pencarian)
                        <a href="{{ route('kucing.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th>Pemilik</th>
                            <th>Ras</th>
                            <th class="text-center">Umur</th>
                            <th>Jenis Kelamin</th>
                            <th>Catatan Kesehatan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kucing as $item)
                            <tr>
                                <td class="text-muted tabular-nums">{{ $kucing->firstItem() + $loop->index }}</td>
                                <td class="fw-bold">{{ $item->nama }}</td>
                                <td>{{ $item->pemilik->nama }}</td>
                                <td class="text-muted">{{ $item->ras ?: '-' }}</td>
                                <td class="text-center tabular-nums">{{ $item->umur }} tahun</td>
                                <td>
                                    <span class="badge {{ $item->jenis_kelamin === 'jantan' ? 'badge-soft-teal' : 'badge-soft-orange' }}">
                                        {{ ucfirst($item->jenis_kelamin) }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $item->catatan_kesehatan ?: '-' }}</td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('kucing.edit', $item) }}" class="btn btn-action-edit">Ubah</a>

                                        @can('admin')
                                            <form action="{{ route('kucing.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data kucing ini?')">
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
                                <td colspan="8">
                                    <div class="empty-state">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <circle cx="7" cy="8" r="2"></circle>
                                            <circle cx="12" cy="6" r="2"></circle>
                                            <circle cx="17" cy="8" r="2"></circle>
                                            <path d="M12 11c-3 0-5 2-5 4.2 0 1.6 1.2 2.8 2.8 2.8h4.4c1.6 0 2.8-1.2 2.8-2.8C17 13 15 11 12 11Z"></path>
                                        </svg>
                                        <p class="mb-0">Belum ada data kucing.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($kucing->hasPages())
            <div class="card-footer-pagination">
                {{ $kucing->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
