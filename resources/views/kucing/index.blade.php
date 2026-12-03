@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Data Kucing</h1>
        <a href="{{ route('kucing.create') }}" class="btn btn-primary">Tambah Kucing</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('kucing.index') }}" class="row g-2 mb-3">
                <div class="col-md-8">
                    <input type="text" name="q" value="{{ $pencarian }}" class="form-control" placeholder="Cari nama kucing, ras, atau nama pemilik...">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                    @if ($pencarian)
                        <a href="{{ route('kucing.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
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
                                <td>{{ $kucing->firstItem() + $loop->index }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->pemilik->nama }}</td>
                                <td>{{ $item->ras ?: '-' }}</td>
                                <td class="text-center">{{ $item->umur }} tahun</td>
                                <td>{{ ucfirst($item->jenis_kelamin) }}</td>
                                <td>{{ $item->catatan_kesehatan ?: '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('kucing.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>

                                    @can('admin')
                                        <form action="{{ route('kucing.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data kucing ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data kucing.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $kucing->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
