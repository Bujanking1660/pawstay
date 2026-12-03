@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Data Pemilik</h1>
        <a href="{{ route('pemilik.create') }}" class="btn btn-primary">Tambah Pemilik</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('pemilik.index') }}" class="row g-2 mb-3">
                <div class="col-md-8">
                    <input type="text" name="q" value="{{ $pencarian }}" class="form-control" placeholder="Cari nama, nomor HP, atau alamat...">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                    @if ($pencarian)
                        <a href="{{ route('pemilik.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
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
                                <td>{{ $pemilik->firstItem() + $loop->index }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->no_hp }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $item->kucing_count }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('pemilik.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>

                                    @can('admin')
                                        <form action="{{ route('pemilik.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pemilik ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data pemilik.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pemilik->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
