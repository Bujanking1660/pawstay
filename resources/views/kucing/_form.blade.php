<div class="mb-3">
    <label for="pemilik_id" class="form-label">Pemilik</label>
    <select id="pemilik_id" name="pemilik_id" class="form-select @error('pemilik_id') is-invalid @enderror" required>
        <option value="">-- Pilih Pemilik --</option>
        @foreach ($pemilik as $item)
            <option value="{{ $item->id }}" @selected((string) old('pemilik_id', $kucing->pemilik_id ?? '') === (string) $item->id)>
                {{ $item->nama }}
            </option>
        @endforeach
    </select>
    @error('pemilik_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Nama Kucing</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $kucing->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" maxlength="100" required>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="ras" class="form-label">Ras <span class="text-muted">(opsional)</span></label>
    <input type="text" id="ras" name="ras" value="{{ old('ras', $kucing->ras ?? '') }}" class="form-control @error('ras') is-invalid @enderror" maxlength="255">
    @error('ras')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="umur" class="form-label">Umur (tahun)</label>
            <input type="number" id="umur" name="umur" value="{{ old('umur', $kucing->umur ?? '') }}" class="form-control @error('umur') is-invalid @enderror" min="0" max="255" placeholder="Contoh: 2" required>
            @error('umur')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="jantan" @selected(old('jenis_kelamin', $kucing->jenis_kelamin ?? '') === 'jantan')>Jantan</option>
                <option value="betina" @selected(old('jenis_kelamin', $kucing->jenis_kelamin ?? '') === 'betina')>Betina</option>
            </select>
            @error('jenis_kelamin')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="catatan_kesehatan" class="form-label">Catatan Kesehatan <span class="text-muted">(opsional)</span></label>
    <textarea id="catatan_kesehatan" name="catatan_kesehatan" rows="3" class="form-control @error('catatan_kesehatan') is-invalid @enderror">{{ old('catatan_kesehatan', $kucing->catatan_kesehatan ?? '') }}</textarea>
    @error('catatan_kesehatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
