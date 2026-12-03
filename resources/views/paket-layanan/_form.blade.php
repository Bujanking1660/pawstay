<div class="mb-3">
    <label for="nama" class="form-label">Nama Paket</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $paket->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" maxlength="100" placeholder="Contoh: Premium" required>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="harga_per_hari" class="form-label">Harga per Hari (Rp)</label>
    <input type="number" id="harga_per_hari" name="harga_per_hari" value="{{ old('harga_per_hari', $paket->harga_per_hari ?? '') }}" class="form-control tabular-nums @error('harga_per_hari') is-invalid @enderror" min="1" placeholder="Contoh: 75000" required>
    @error('harga_per_hari')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-0">
    <label for="fasilitas" class="form-label">Fasilitas <span class="text-muted fw-normal">(opsional)</span></label>
    <textarea id="fasilitas" name="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror" placeholder="Contoh: Kandang luas, makan 2x sehari, grooming ringan">{{ old('fasilitas', $paket->fasilitas ?? '') }}</textarea>
    @error('fasilitas')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
