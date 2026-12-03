@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <p class="fw-bold mb-1">Periksa kembali data yang Anda isi:</p>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
