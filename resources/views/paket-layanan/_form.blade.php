<div class="mb-3">
    <label for="nama" class="form-label">Nama Paket</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $paket->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" maxlength="100" required>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="harga_per_hari" class="form-label">Harga per Hari</label>
    <input type="number" id="harga_per_hari" name="harga_per_hari" value="{{ old('harga_per_hari', $paket->harga_per_hari ?? '') }}" class="form-control @error('harga_per_hari') is-invalid @enderror" min="1" required>
    @error('harga_per_hari')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="fasilitas" class="form-label">Fasilitas <span class="text-muted">(opsional)</span></label>
    <textarea id="fasilitas" name="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror">{{ old('fasilitas', $paket->fasilitas ?? '') }}</textarea>
    @error('fasilitas')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
