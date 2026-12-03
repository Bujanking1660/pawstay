@extends('layouts.app')

@section('title', 'Ubah Penitipan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('penitipan.index') }}" class="back-link">&larr; Kembali ke Data Penitipan</a>

            <div class="card">
                <div class="card-header">
                    <span class="d-block">Ubah Penitipan</span>
                    <small class="text-muted fw-normal">Perbarui jadwal, paket, atau status penitipan {{ $penitipan->kucing->nama }}.</small>
                </div>

                <div class="card-body">
                    <form action="{{ route('penitipan.update', $penitipan) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('penitipan._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="{{ route('penitipan.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
