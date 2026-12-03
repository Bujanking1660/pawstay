<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;
use Illuminate\Http\Request;

class PemilikController extends Controller
{
    /**
     * Tampilkan daftar pemilik beserta pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $pencarian = $request->input('q');

        $pemilik = Pemilik::query()
            ->when($pencarian, function ($query, $pencarian) {
                $query->where('nama', 'like', "%{$pencarian}%")
                    ->orWhere('no_hp', 'like', "%{$pencarian}%")
                    ->orWhere('alamat', 'like', "%{$pencarian}%");
            })
            ->withCount('kucing')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.index', compact('pemilik', 'pencarian'));
    }

    /**
     * Tampilkan form tambah pemilik.
     */
    public function create()
    {
        return view('pemilik.create');
    }

    /**
     * Simpan data pemilik baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'numeric', 'digits_between:9,15'],
            'alamat' => ['required', 'string'],
        ]);

        Pemilik::create($data);

        return redirect()->route('pemilik.index')
            ->with('success', 'Data pemilik berhasil ditambahkan.');
    }

    /**
     * Tampilkan form ubah pemilik.
     */
    public function edit(Pemilik $pemilik)
    {
        return view('pemilik.edit', compact('pemilik'));
    }

    /**
     * Perbarui data pemilik.
     */
    public function update(Request $request, Pemilik $pemilik)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'numeric', 'digits_between:9,15'],
            'alamat' => ['required', 'string'],
        ]);

        $pemilik->update($data);

        return redirect()->route('pemilik.index')
            ->with('success', 'Data pemilik berhasil diperbarui.');
    }

    /**
     * Hapus data pemilik jika belum memiliki kucing.
     */
    public function destroy(Pemilik $pemilik)
    {
        if ($pemilik->kucing()->exists()) {
            return redirect()->route('pemilik.index')
                ->with('error', 'Pemilik tidak dapat dihapus karena masih memiliki data kucing.');
        }

        $pemilik->delete();

        return redirect()->route('pemilik.index')
            ->with('success', 'Data pemilik berhasil dihapus.');
    }
}
