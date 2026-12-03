<?php

namespace Database\Seeders;

use App\Models\Kucing;
use App\Models\PaketLayanan;
use App\Models\Pemilik;
use App\Models\Penitipan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi database dengan data contoh untuk demo.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin PawStay',
            'email' => 'admin@pawstay.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas PawStay',
            'email' => 'petugas@pawstay.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $reguler = PaketLayanan::create([
            'nama' => 'Reguler',
            'harga_per_hari' => 50000,
            'fasilitas' => 'Kandang standar, makan 2x sehari, air minum, litter box',
        ]);

        $premium = PaketLayanan::create([
            'nama' => 'Premium',
            'harga_per_hari' => 75000,
            'fasilitas' => 'Kandang luas, makan 2x sehari, camilan, grooming ringan',
        ]);

        $vip = PaketLayanan::create([
            'nama' => 'VIP',
            'harga_per_hari' => 120000,
            'fasilitas' => 'Kamar pribadi ber-AC, makan 3x sehari, grooming, waktu bermain',
        ]);

        $budi = Pemilik::create([
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567801',
            'alamat' => 'Jl. Melati No. 12, Bandung',
        ]);

        $siti = Pemilik::create([
            'nama' => 'Siti Aminah',
            'no_hp' => '081234567802',
            'alamat' => 'Jl. Kenanga No. 5, Bandung',
        ]);

        $rudi = Pemilik::create([
            'nama' => 'Rudi Hartono',
            'no_hp' => '081234567803',
            'alamat' => 'Jl. Anggrek No. 8, Cimahi',
        ]);

        $milo = Kucing::create([
            'pemilik_id' => $budi->id,
            'nama' => 'Milo',
            'ras' => 'Persia',
            'umur' => 2,
            'jenis_kelamin' => 'jantan',
            'catatan_kesehatan' => 'Vaksin lengkap',
        ]);

        $luna = Kucing::create([
            'pemilik_id' => $siti->id,
            'nama' => 'Luna',
            'ras' => 'Anggora',
            'umur' => 1,
            'jenis_kelamin' => 'betina',
            'catatan_kesehatan' => 'Sedang pemulihan ringan',
        ]);

        $oreo = Kucing::create([
            'pemilik_id' => $budi->id,
            'nama' => 'Oreo',
            'ras' => 'Domestik',
            'umur' => 3,
            'jenis_kelamin' => 'jantan',
            'catatan_kesehatan' => null,
        ]);

        $cimol = Kucing::create([
            'pemilik_id' => $rudi->id,
            'nama' => 'Cimol',
            'ras' => 'British Shorthair',
            'umur' => 2,
            'jenis_kelamin' => 'betina',
            'catatan_kesehatan' => 'Alergi makanan berbahan ayam',
        ]);

        $this->buatPenitipan($milo, $premium, -2, 3, 'dititipkan', 'Makanan khusus disiapkan pemilik.');
        $this->buatPenitipan($luna, $reguler, -1, 2, 'dititipkan', null);
        $this->buatPenitipan($oreo, $vip, -10, -6, 'selesai', 'Sudah dijemput pemilik.');
        $this->buatPenitipan($cimol, $reguler, -5, -3, 'dibatalkan', 'Dibatalkan karena kucing sakit.');
    }

    /**
     * Buat satu data penitipan sekaligus menghitung total biayanya.
     */
    private function buatPenitipan(
        Kucing $kucing,
        PaketLayanan $paket,
        int $mulai,
        int $selesai,
        string $status,
        ?string $catatan
    ): void {
        $tanggalMasuk = now()->startOfDay()->addDays($mulai);
        $tanggalKeluar = now()->startOfDay()->addDays($selesai);

        $lamaMenginap = max(1, (int) $tanggalMasuk->diffInDays($tanggalKeluar));

        Penitipan::create([
            'kucing_id' => $kucing->id,
            'paket_layanan_id' => $paket->id,
            'tanggal_masuk' => $tanggalMasuk->toDateString(),
            'tanggal_keluar' => $tanggalKeluar->toDateString(),
            'total_biaya' => $lamaMenginap * $paket->harga_per_hari,
            'status' => $status,
            'catatan' => $catatan,
        ]);
    }
}
