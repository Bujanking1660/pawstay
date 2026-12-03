@extends('layouts.app')

@section('title', 'Tambah Pemilik')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('pemilik.index') }}" class="back-link">&larr; Kembali ke Data Pemilik</a>

            <div class="card">
                <div class="card-header">
                    <span class="d-block">Tambah Pemilik</span>
                    <small class="text-muted fw-normal">Isi data kontak pemilik kucing dengan lengkap.</small>
                </div>

                <div class="card-body">
                    <form action="{{ route('pemilik.store') }}" method="POST">
                        @csrf

                        @include('pemilik._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('pemilik.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
