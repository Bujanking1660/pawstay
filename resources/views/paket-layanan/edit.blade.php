@extends('layouts.app')

@section('title', 'Ubah Paket Layanan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('paket-layanan.index') }}" class="back-link">&larr; Kembali ke Data Paket Layanan</a>

            <div class="card">
                <div class="card-header">
                    <span class="d-block">Ubah Paket Layanan</span>
                    <small class="text-muted fw-normal">Perbarui tarif atau fasilitas untuk paket {{ $paket->nama }}.</small>
                </div>

                <div class="card-body">
                    <form action="{{ route('paket-layanan.update', $paket) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('paket-layanan._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="{{ route('paket-layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
