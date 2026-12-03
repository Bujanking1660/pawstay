@extends('layouts.app')

@section('title', 'Ubah Pemilik')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('pemilik.index') }}" class="back-link">&larr; Kembali ke Data Pemilik</a>

            <div class="card">
                <div class="card-header">
                    <span class="d-block">Ubah Pemilik</span>
                    <small class="text-muted fw-normal">Perbarui informasi kontak pemilik {{ $pemilik->nama }}.</small>
                </div>

                <div class="card-body">
                    <form action="{{ route('pemilik.update', $pemilik) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('pemilik._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="{{ route('pemilik.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
