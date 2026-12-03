@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Data Paket Layanan</h1>
        <a href="{{ route('paket-layanan.create') }}" class="btn btn-primary">Tambah Paket</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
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
                                <td>{{ $paket->firstItem() + $loop->index }}</td>
                                <td>{{ $item->nama }}</td>
                                <td class="text-end">Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}</td>
                                <td>{{ $item->fasilitas ?: '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('paket-layanan.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>

                                    <form action="{{ route('paket-layanan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus paket layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data paket layanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $paket->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
