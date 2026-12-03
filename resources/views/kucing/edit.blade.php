@extends('layouts.app')

@section('title', 'Ubah Kucing')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('kucing.index') }}" class="back-link">&larr; Kembali ke Data Kucing</a>

            <div class="card">
                <div class="card-header">
                    <span class="d-block">Ubah Kucing</span>
                    <small class="text-muted fw-normal">Perbarui profil dan catatan kesehatan {{ $kucing->nama }}.</small>
                </div>

                <div class="card-body">
                    <form action="{{ route('kucing.update', $kucing) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('kucing._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="{{ route('kucing.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
