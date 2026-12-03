<?php

namespace Tests\Feature;

use App\Models\Kucing;
use App\Models\PaketLayanan;
use App\Models\Pemilik;
use App\Models\Penitipan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenitipanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('penitipan.index'))->assertRedirect(route('login'));
    }

    public function test_daftar_penitipan_menampilkan_relasi_dan_total(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik(['nama' => 'Budi Santoso']);
        $kucing = $this->buatKucing($pemilik, ['nama' => 'Milo']);
        $paket = $this->buatPaket(['nama' => 'Premium', 'harga_per_hari' => 75000]);
        $this->buatPenitipan($kucing, $paket, '2026-01-01', '2026-01-04', 'dititipkan');

        $this->actingAs($petugas)
            ->get(route('penitipan.index'))
            ->assertOk()
            ->assertSee('Milo')
            ->assertSee('Budi Santoso')
            ->assertSee('Premium')
            ->assertSee('225.000');
    }

    public function test_pencarian_penitipan_berdasarkan_nama_kucing_dan_pemilik(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $budi = $this->buatPemilik(['nama' => 'Budi Santoso']);
        $siti = $this->buatPemilik(['nama' => 'Siti Aminah']);
        $paket = $this->buatPaket();

        $this->buatPenitipan($this->buatKucing($budi, ['nama' => 'Milo']), $paket);
        $this->buatPenitipan($this->buatKucing($siti, ['nama' => 'Luna']), $paket);

        $this->actingAs($petugas)
            ->get(route('penitipan.index', ['q' => 'Milo']))
            ->assertOk()
            ->assertSee('Milo')
            ->assertDontSee('Luna');

        $this->actingAs($petugas)
            ->get(route('penitipan.index', ['q' => 'Siti']))
            ->assertOk()
            ->assertSee('Luna')
            ->assertDontSee('Milo');
    }

    public function test_filter_status_penitipan_berfungsi(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik();
        $paket = $this->buatPaket();

        $this->buatPenitipan($this->buatKucing($pemilik, ['nama' => 'Milo']), $paket, '2026-01-01', '2026-01-03', 'dititipkan');
        $this->buatPenitipan($this->buatKucing($pemilik, ['nama' => 'Luna']), $paket, '2026-01-01', '2026-01-03', 'selesai');

        $this->actingAs($petugas)
            ->get(route('penitipan.index', ['status' => 'selesai']))
            ->assertOk()
            ->assertSee('Luna')
            ->assertDontSee('Milo');
    }

    public function test_petugas_dapat_menambah_penitipan_dan_total_dihitung_otomatis(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $kucing = $this->buatKucing($this->buatPemilik());
        $paket = $this->buatPaket(['harga_per_hari' => 50000]);

        $response = $this->actingAs($petugas)->post(route('penitipan.store'), [
            'kucing_id' => $kucing->id,
            'paket_layanan_id' => $paket->id,
            'tanggal_masuk' => '2026-02-01',
            'tanggal_keluar' => '2026-02-04',
            'status' => 'dititipkan',
            'catatan' => 'Makanan khusus',
        ]);

        $response->assertRedirect(route('penitipan.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('penitipan', [
            'kucing_id' => $kucing->id,
            'paket_layanan_id' => $paket->id,
            'total_biaya' => 150000,
        ]);
    }

    public function test_total_biaya_minimal_satu_hari(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $kucing = $this->buatKucing($this->buatPemilik());
        $paket = $this->buatPaket(['harga_per_hari' => 50000]);

        $this->actingAs($petugas)->post(route('penitipan.store'), [
            'kucing_id' => $kucing->id,
            'paket_layanan_id' => $paket->id,
            'tanggal_masuk' => '2026-02-01',
            'tanggal_keluar' => '2026-02-01',
            'status' => 'dititipkan',
        ]);

        $this->assertDatabaseHas('penitipan', ['total_biaya' => 50000]);
    }

    public function test_validasi_form_penitipan_berjalan(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $response = $this->actingAs($petugas)->post(route('penitipan.store'), [
            'kucing_id' => 999,
            'paket_layanan_id' => 999,
            'tanggal_masuk' => '2026-02-05',
            'tanggal_keluar' => '2026-02-01',
            'status' => 'lainnya',
        ]);

        $response->assertSessionHasErrors(['kucing_id', 'paket_layanan_id', 'tanggal_keluar', 'status']);
        $this->assertDatabaseCount('penitipan', 0);
    }

    public function test_petugas_dapat_mengubah_penitipan_dan_total_dihitung_ulang(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $kucing = $this->buatKucing($this->buatPemilik());
        $reguler = $this->buatPaket(['nama' => 'Reguler', 'harga_per_hari' => 50000]);
        $premium = $this->buatPaket(['nama' => 'Premium', 'harga_per_hari' => 75000]);
        $penitipan = $this->buatPenitipan($kucing, $reguler, '2026-01-01', '2026-01-04', 'dititipkan');

        $response = $this->actingAs($petugas)->put(route('penitipan.update', $penitipan), [
            'kucing_id' => $kucing->id,
            'paket_layanan_id' => $premium->id,
            'tanggal_masuk' => '2026-01-01',
            'tanggal_keluar' => '2026-01-06',
            'status' => 'selesai',
            'catatan' => 'Sudah dijemput',
        ]);

        $response->assertRedirect(route('penitipan.index'));
        $this->assertDatabaseHas('penitipan', [
            'id' => $penitipan->id,
            'paket_layanan_id' => $premium->id,
            'status' => 'selesai',
            'total_biaya' => 375000,
        ]);
    }

    public function test_petugas_tidak_dapat_menghapus_penitipan(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $penitipan = $this->buatPenitipan(
            $this->buatKucing($this->buatPemilik()),
            $this->buatPaket()
        );

        $this->actingAs($petugas)
            ->delete(route('penitipan.destroy', $penitipan))
            ->assertForbidden();

        $this->assertDatabaseHas('penitipan', ['id' => $penitipan->id]);
    }

    public function test_admin_dapat_menghapus_penitipan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $penitipan = $this->buatPenitipan(
            $this->buatKucing($this->buatPemilik()),
            $this->buatPaket()
        );

        $response = $this->actingAs($admin)->delete(route('penitipan.destroy', $penitipan));

        $response->assertRedirect(route('penitipan.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('penitipan', ['id' => $penitipan->id]);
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
        string $masuk = '2026-01-01',
        string $keluar = '2026-01-03',
        string $status = 'dititipkan'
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
