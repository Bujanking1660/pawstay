<?php

namespace App\Http\Controllers;

use App\Models\Kucing;
use App\Models\PaketLayanan;
use App\Models\Penitipan;
use Illuminate\Http\Request;

class PenitipanController extends Controller
{
    /**
     * Tampilkan daftar penitipan beserta pencarian, filter status, dan paginasi.
     */
    public function index(Request $request)
    {
        $pencarian = $request->input('q');
        $status = $request->input('status');

        $penitipan = Penitipan::query()
            ->with(['kucing.pemilik', 'paketLayanan'])
            ->when($pencarian, function ($query, $pencarian) {
                $query->where(function ($query) use ($pencarian) {
                    $query->whereHas('kucing', function ($query) use ($pencarian) {
                        $query->where('nama', 'like', "%{$pencarian}%")
                            ->orWhereHas('pemilik', function ($query) use ($pencarian) {
                                $query->where('nama', 'like', "%{$pencarian}%");
                            });
                    });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('tanggal_masuk')
            ->paginate(10)
            ->withQueryString();

        return view('penitipan.index', compact('penitipan', 'pencarian', 'status'));
    }

    /**
     * Tampilkan form tambah penitipan.
     */
    public function create()
    {
        $kucing = Kucing::with('pemilik')->orderBy('nama')->get();
        $paket = PaketLayanan::orderBy('nama')->get();

        return view('penitipan.create', compact('kucing', 'paket'));
    }

    /**
     * Simpan data penitipan baru beserta total biayanya.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->aturanValidasi());

        $penitipan = new Penitipan($data);
        $penitipan->total_biaya = $penitipan->hitungTotalBiaya();
        $penitipan->save();

        return redirect()->route('penitipan.index')
            ->with('success', 'Data penitipan berhasil ditambahkan.');
    }

    /**
     * Tampilkan form ubah penitipan.
     */
    public function edit(Penitipan $penitipan)
    {
        $kucing = Kucing::with('pemilik')->orderBy('nama')->get();
        $paket = PaketLayanan::orderBy('nama')->get();

        return view('penitipan.edit', compact('penitipan', 'kucing', 'paket'));
    }

    /**
     * Perbarui data penitipan dan hitung ulang total biayanya.
     */
    public function update(Request $request, Penitipan $penitipan)
    {
        $data = $request->validate($this->aturanValidasi());

        $penitipan->fill($data);
        $penitipan->total_biaya = $penitipan->hitungTotalBiaya();
        $penitipan->save();

        return redirect()->route('penitipan.index')
            ->with('success', 'Data penitipan berhasil diperbarui.');
    }

    /**
     * Hapus data penitipan.
     */
    public function destroy(Penitipan $penitipan)
    {
        $penitipan->delete();

        return redirect()->route('penitipan.index')
            ->with('success', 'Data penitipan berhasil dihapus.');
    }

    /**
     * Aturan validasi form penitipan.
     */
    private function aturanValidasi(): array
    {
        return [
            'kucing_id' => ['required', 'exists:kucing,id'],
            'paket_layanan_id' => ['required', 'exists:paket_layanan,id'],
            'tanggal_masuk' => ['required', 'date'],
            'tanggal_keluar' => ['required', 'date', 'after_or_equal:tanggal_masuk'],
            'status' => ['required', 'in:dititipkan,selesai,dibatalkan'],
            'catatan' => ['nullable', 'string'],
        ];
    }
}
