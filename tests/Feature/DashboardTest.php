<?php

namespace Tests\Feature;

use App\Models\Kucing;
use App\Models\PaketLayanan;
use App\Models\Pemilik;
use App\Models\Penitipan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
    }

    public function test_dashboard_menampilkan_ringkasan_sesuai_data(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $budi = $this->buatPemilik(['nama' => 'Budi Santoso']);
        $this->buatPemilik(['nama' => 'Siti Aminah']);
        $paket = $this->buatPaket();
        $milo = $this->buatKucing($budi, ['nama' => 'Milo']);
        $luna = $this->buatKucing($budi, ['nama' => 'Luna']);

        $this->buatPenitipan($milo, $paket, '2026-01-01', '2026-01-05', 'dititipkan');
        $this->buatPenitipan($luna, $paket, '2026-01-02', '2026-01-06', 'dititipkan');
        $this->buatPenitipan($milo, $paket, '2025-12-01', '2025-12-03', 'selesai');
        $this->buatPenitipan($luna, $paket, '2025-11-01', '2025-11-03', 'dibatalkan');

        $this->actingAs($petugas)
            ->get(route('home'))
            ->assertOk()
            ->assertViewHas('sedangDititipkan', 2)
            ->assertViewHas('penitipanSelesai', 1)
            ->assertViewHas('totalPemilik', 2);
    }

    public function test_dashboard_menampilkan_penitipan_aktif_terdekat_saja(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik();
        $paket = $this->buatPaket();
        $milo = $this->buatKucing($pemilik, ['nama' => 'Milo']);
        $luna = $this->buatKucing($pemilik, ['nama' => 'Luna']);
        $oreo = $this->buatKucing($pemilik, ['nama' => 'Oreo']);

        $terdekat = $this->buatPenitipan($milo, $paket, '2026-01-01', '2026-01-05', 'dititipkan');
        $this->buatPenitipan($luna, $paket, '2026-01-01', '2026-01-20', 'dititipkan');
        $this->buatPenitipan($oreo, $paket, '2026-01-01', '2026-01-02', 'selesai');

        $this->actingAs($petugas)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Milo')
            ->assertSee('Luna')
            ->assertDontSee('Oreo')
            ->assertViewHas('penitipanAktif', function ($items) use ($terdekat) {
                return $items->first()->id === $terdekat->id;
            });
    }

    public function test_daftar_penitipan_aktif_maksimal_lima_baris(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik();
        $paket = $this->buatPaket();

        foreach (range(1, 6) as $nomor) {
            $kucing = $this->buatKucing($pemilik, ['nama' => "Kucing {$nomor}"]);
            $this->buatPenitipan($kucing, $paket, '2026-01-01', '2026-01-10', 'dititipkan');
        }

        $this->actingAs($petugas)
            ->get(route('home'))
            ->assertOk()
            ->assertViewHas('penitipanAktif', function ($items) {
                return $items->count() === 5;
            });
    }

    private function buatPemilik(array $data = []): Pemilik
    {
        return Pemilik::create(array_merge([
            'nama' => 'Pemilik Contoh',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Contoh No. 1',
        ], $data));
    }

    private function buatKucing(Pemilik $pemilik, array $data = []): Kucing
    {
        return Kucing::create(array_merge([
            'pemilik_id' => $pemilik->id,
            'nama' => 'Kucing Contoh',
            'ras' => 'Persia',
            'umur' => 2,
            'jenis_kelamin' => 'jantan',
            'catatan_kesehatan' => null,
        ], $data));
    }

    private function buatPaket(array $data = []): PaketLayanan
    {
        return PaketLayanan::create(array_merge([
            'nama' => 'Reguler',
            'harga_per_hari' => 50000,
            'fasilitas' => 'Kandang standar',
        ], $data));
    }

    private function buatPenitipan(
        Kucing $kucing,
        PaketLayanan $paket,
        string $masuk,
        string $keluar,
        string $status
    ): Penitipan {
        $penitipan = new Penitipan([
            'kucing_id' => $kucing->id,
            'paket_layanan_id' => $paket->id,
            'tanggal_masuk' => $masuk,
            'tanggal_keluar' => $keluar,
            'status' => $status,
            'catatan' => null,
        ]);
        $penitipan->total_biaya = $penitipan->hitungTotalBiaya();
        $penitipan->save();

        return $penitipan;
    }
}
