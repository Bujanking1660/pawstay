<div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $pemilik->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" maxlength="100" required>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="no_hp" class="form-label">Nomor HP</label>
    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $pemilik->no_hp ?? '') }}" class="form-control @error('no_hp') is-invalid @enderror" inputmode="numeric" placeholder="Contoh: 081234567890" required>
    @error('no_hp')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $pemilik->alamat ?? '') }}</textarea>
    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
