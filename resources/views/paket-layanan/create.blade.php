@extends('layouts.app')

@section('title', 'Tambah Paket Layanan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('paket-layanan.index') }}" class="back-link">&larr; Kembali ke Data Paket Layanan</a>

            <div class="card">
                <div class="card-header">
                    <span class="d-block">Tambah Paket Layanan</span>
                    <small class="text-muted fw-normal">Tambahkan jenis paket penitipan baru beserta tarif per harinya.</small>
                </div>

                <div class="card-body">
                    <form action="{{ route('paket-layanan.store') }}" method="POST">
                        @csrf

                        @include('paket-layanan._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('paket-layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
