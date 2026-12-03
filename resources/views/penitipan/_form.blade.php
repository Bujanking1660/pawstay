<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="kucing_id" class="form-label">Kucing</label>
            <select id="kucing_id" name="kucing_id" class="form-select @error('kucing_id') is-invalid @enderror" required>
                <option value="">-- Pilih Kucing --</option>
                @foreach ($kucing as $item)
                    <option value="{{ $item->id }}" @selected((string) old('kucing_id', $penitipan->kucing_id ?? '') === (string) $item->id)>
                        {{ $item->nama }} - {{ $item->pemilik->nama }}
                    </option>
                @endforeach
            </select>
            @error('kucing_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="paket_layanan_id" class="form-label">Paket Layanan</label>
            <select id="paket_layanan_id" name="paket_layanan_id" class="form-select @error('paket_layanan_id') is-invalid @enderror" required>
                <option value="">-- Pilih Paket --</option>
                @foreach ($paket as $item)
                    <option value="{{ $item->id }}" data-harga="{{ $item->harga_per_hari }}" @selected((string) old('paket_layanan_id', $penitipan->paket_layanan_id ?? '') === (string) $item->id)>
                        {{ $item->nama }} - Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}/hari
                    </option>
                @endforeach
            </select>
            @error('paket_layanan_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
            <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', isset($penitipan) ? $penitipan->tanggal_masuk->format('Y-m-d') : '') }}" class="form-control @error('tanggal_masuk') is-invalid @enderror" required>
            @error('tanggal_masuk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
            <input type="date" id="tanggal_keluar" name="tanggal_keluar" value="{{ old('tanggal_keluar', isset($penitipan) ? $penitipan->tanggal_keluar->format('Y-m-d') : '') }}" class="form-control @error('tanggal_keluar') is-invalid @enderror" required>
            @error('tanggal_keluar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
        <option value="">-- Pilih Status --</option>
        <option value="dititipkan" @selected(old('status', $penitipan->status ?? '') === 'dititipkan')>Dititipkan</option>
        <option value="selesai" @selected(old('status', $penitipan->status ?? '') === 'selesai')>Selesai</option>
        <option value="dibatalkan" @selected(old('status', $penitipan->status ?? '') === 'dibatalkan')>Dibatalkan</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="catatan" class="form-label">Catatan <span class="text-muted">(opsional)</span></label>
    <textarea id="catatan" name="catatan" rows="3" class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan', $penitipan->catatan ?? '') }}</textarea>
    @error('catatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="cost-preview-box d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
    <div class="small">
        Total biaya dihitung otomatis dari lama menginap &times; harga paket per hari.
        @isset($penitipan)
            <span class="d-block mt-1">Total saat ini: <strong class="tabular-nums">Rp {{ number_format($penitipan->total_biaya, 0, ',', '.') }}</strong>.</span>
        @endisset
    </div>
    <div id="estimasi-biaya" class="fw-bold text-nowrap tabular-nums d-none"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const paketSelect = document.getElementById('paket_layanan_id');
    const masukInput = document.getElementById('tanggal_masuk');
    const keluarInput = document.getElementById('tanggal_keluar');
    const previewEl = document.getElementById('estimasi-biaya');

    if (!paketSelect || !masukInput || !keluarInput || !previewEl) {
        return;
    }

    function updateEstimate() {
        const option = paketSelect.options[paketSelect.selectedIndex];
        const harga = Number(option ? option.dataset.harga : 0);
        const masuk = masukInput.value;
        const keluar = keluarInput.value;

        if (!harga || !masuk || !keluar) {
            previewEl.classList.add('d-none');
            return;
        }

        const start = new Date(masuk + 'T00:00:00');
        const end = new Date(keluar + 'T00:00:00');
        if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end < start) {
            previewEl.classList.add('d-none');
            return;
        }

        const diffDays = Math.round((end - start) / 86400000);
        const lama = Math.max(1, diffDays);
        const total = lama * harga;
        previewEl.textContent = lama + ' hari · Rp ' + total.toLocaleString('id-ID');
        previewEl.classList.remove('d-none');
    }

    paketSelect.addEventListener('change', updateEstimate);
    masukInput.addEventListener('change', updateEstimate);
    keluarInput.addEventListener('change', updateEstimate);
    updateEstimate();
});
</script>
