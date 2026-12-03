@extends('layouts.app')

@section('title', 'Tambah Penitipan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('penitipan.index') }}" class="back-link">&larr; Kembali ke Data Penitipan</a>

            <div class="card">
                <div class="card-header">
                    <span class="d-block">Tambah Penitipan</span>
                    <small class="text-muted fw-normal">Pilih kucing, paket layanan, dan jadwal menginap.</small>
                </div>

                <div class="card-body">
                    <form action="{{ route('penitipan.store') }}" method="POST">
                        @csrf

                        @include('penitipan._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('penitipan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
