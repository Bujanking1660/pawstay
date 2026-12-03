<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;
use App\Models\Penitipan;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman dashboard dengan ringkasan data penitipan.
     */
    public function index()
    {
        $sedangDititipkan = Penitipan::where('status', 'dititipkan')->count();
        $penitipanSelesai = Penitipan::where('status', 'selesai')->count();
        $totalPemilik = Pemilik::count();

        $penitipanAktif = Penitipan::query()
            ->with(['kucing.pemilik', 'paketLayanan'])
            ->where('status', 'dititipkan')
            ->orderBy('tanggal_keluar')
            ->limit(5)
            ->get();

        return view('home', compact(
            'sedangDititipkan',
            'penitipanSelesai',
            'totalPemilik',
            'penitipanAktif'
        ));
    }
}
