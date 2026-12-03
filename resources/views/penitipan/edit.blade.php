@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Ubah Penitipan</div>

                <div class="card-body">
                    <form action="{{ route('penitipan.update', $penitipan) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('penitipan._form')

                        <div class="d-flex gap-2">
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
