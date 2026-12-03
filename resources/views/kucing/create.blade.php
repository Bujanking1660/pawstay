@extends('layouts.app')

@section('title', 'Tambah Kucing')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('kucing.index') }}" class="back-link">&larr; Kembali ke Data Kucing</a>

            <div class="card">
                <div class="card-header">
                    <span class="d-block">Tambah Kucing</span>
                    <small class="text-muted fw-normal">Catat profil kucing beserta pemilik dan catatan kesehatannya.</small>
                </div>

                <div class="card-body">
                    <form action="{{ route('kucing.store') }}" method="POST">
                        @csrf

                        @include('kucing._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('kucing.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
