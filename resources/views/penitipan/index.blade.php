@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Data Penitipan</h1>
        <a href="{{ route('penitipan.create') }}" class="btn btn-primary">Tambah Penitipan</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('penitipan.index') }}" class="row g-2 mb-3">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ $pencarian }}" class="form-control" placeholder="Cari nama kucing atau pemilik...">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="dititipkan" @selected($status === 'dititipkan')>Dititipkan</option>
                        <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                        <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                    @if ($pencarian || $status)
                        <a href="{{ route('penitipan.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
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
                                    'dititipkan' => 'bg-primary',
                                    'selesai' => 'bg-success',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <tr>
                                <td>{{ $penitipan->firstItem() + $loop->index }}</td>
                                <td>{{ $item->kucing->nama }}</td>
                                <td>{{ $item->kucing->pemilik->nama }}</td>
                                <td>{{ $item->paketLayanan->nama }}</td>
                                <td>{{ $item->tanggal_masuk->format('d-m-Y') }}</td>
                                <td>{{ $item->tanggal_keluar->format('d-m-Y') }}</td>
                                <td class="text-end">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $warnaBadge }}">{{ ucfirst($item->status) }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('penitipan.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>

                                    @can('admin')
                                        <form action="{{ route('penitipan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data penitipan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada data penitipan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $penitipan->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
