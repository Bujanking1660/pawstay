<?php

namespace App\Http\Controllers;

use App\Models\Kucing;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class KucingController extends Controller
{
    /**
     * Tampilkan daftar kucing beserta pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $pencarian = $request->input('q');

        $kucing = Kucing::query()
            ->with('pemilik')
            ->when($pencarian, function ($query, $pencarian) {
                $query->where(function ($query) use ($pencarian) {
                    $query->where('nama', 'like', "%{$pencarian}%")
                        ->orWhere('ras', 'like', "%{$pencarian}%")
                        ->orWhereHas('pemilik', function ($query) use ($pencarian) {
                            $query->where('nama', 'like', "%{$pencarian}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kucing.index', compact('kucing', 'pencarian'));
    }

    /**
     * Tampilkan form tambah kucing.
     */
    public function create()
    {
        $pemilik = Pemilik::orderBy('nama')->get();

        return view('kucing.create', compact('pemilik'));
    }

    /**
     * Simpan data kucing baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->aturanValidasi());

        Kucing::create($data);

        return redirect()->route('kucing.index')
            ->with('success', 'Data kucing berhasil ditambahkan.');
    }

    /**
     * Tampilkan form ubah kucing.
     */
    public function edit(Kucing $kucing)
    {
        $pemilik = Pemilik::orderBy('nama')->get();

        return view('kucing.edit', compact('kucing', 'pemilik'));
    }

    /**
     * Perbarui data kucing.
     */
    public function update(Request $request, Kucing $kucing)
    {
        $data = $request->validate($this->aturanValidasi());

        $kucing->update($data);

        return redirect()->route('kucing.index')
            ->with('success', 'Data kucing berhasil diperbarui.');
    }

    /**
     * Hapus data kucing jika belum memiliki riwayat penitipan.
     */
    public function destroy(Kucing $kucing)
    {
        if ($kucing->penitipan()->exists()) {
            return redirect()->route('kucing.index')
                ->with('error', 'Kucing tidak dapat dihapus karena masih memiliki data penitipan.');
        }

        $kucing->delete();

        return redirect()->route('kucing.index')
            ->with('success', 'Data kucing berhasil dihapus.');
    }

    /**
     * Aturan validasi form kucing.
     */
    private function aturanValidasi(): array
    {
        return [
            'pemilik_id' => ['required', 'exists:pemilik,id'],
            'nama' => ['required', 'string', 'max:100'],
            'ras' => ['nullable', 'string', 'max:255'],
            'umur' => ['required', 'integer', 'min:0', 'max:255'],
            'jenis_kelamin' => ['required', 'in:jantan,betina'],
            'catatan_kesehatan' => ['nullable', 'string'],
        ];
    }
}
