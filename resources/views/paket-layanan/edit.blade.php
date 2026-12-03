@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Ubah Paket Layanan</div>

                <div class="card-body">
                    <form action="{{ route('paket-layanan.update', $paket) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('paket-layanan._form')

                        <div class="d-flex gap-2">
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
