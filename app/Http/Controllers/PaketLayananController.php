<?php

namespace App\Http\Controllers;

use App\Models\PaketLayanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaketLayananController extends Controller
{
    /**
     * Tampilkan daftar paket layanan.
     */
    public function index()
    {
        $paket = PaketLayanan::query()
            ->orderBy('nama')
            ->paginate(10);

        return view('paket-layanan.index', compact('paket'));
    }

    /**
     * Tampilkan form tambah paket layanan.
     */
    public function create()
    {
        return view('paket-layanan.create');
    }

    /**
     * Simpan data paket layanan baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->aturanValidasi());

        PaketLayanan::create($data);

        return redirect()->route('paket-layanan.index')
            ->with('success', 'Data paket layanan berhasil ditambahkan.');
    }

    /**
     * Tampilkan form ubah paket layanan.
     */
    public function edit(PaketLayanan $paket)
    {
        return view('paket-layanan.edit', compact('paket'));
    }

    /**
     * Perbarui data paket layanan.
     */
    public function update(Request $request, PaketLayanan $paket)
    {
        $data = $request->validate($this->aturanValidasi($paket));

        $paket->update($data);

        return redirect()->route('paket-layanan.index')
            ->with('success', 'Data paket layanan berhasil diperbarui.');
    }

    /**
     * Hapus paket layanan jika belum dipakai penitipan.
     */
    public function destroy(PaketLayanan $paket)
    {
        if ($paket->penitipan()->exists()) {
            return redirect()->route('paket-layanan.index')
                ->with('error', 'Paket layanan tidak dapat dihapus karena masih digunakan data penitipan.');
        }

        $paket->delete();

        return redirect()->route('paket-layanan.index')
            ->with('success', 'Data paket layanan berhasil dihapus.');
    }

    /**
     * Aturan validasi form paket layanan.
     */
    private function aturanValidasi(?PaketLayanan $paket = null): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('paket_layanan', 'nama')->ignore($paket?->id),
            ],
            'harga_per_hari' => ['required', 'integer', 'min:1'],
            'fasilitas' => ['nullable', 'string'],
        ];
    }
}
