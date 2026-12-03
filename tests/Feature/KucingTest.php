<?php

namespace Tests\Feature;

use App\Models\Kucing;
use App\Models\PaketLayanan;
use App\Models\Pemilik;
use App\Models\Penitipan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KucingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('kucing.index'))->assertRedirect(route('login'));
    }

    public function test_daftar_kucing_menampilkan_nama_pemilik(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik(['nama' => 'Budi Santoso']);
        $this->buatKucing($pemilik, ['nama' => 'Milo']);

        $this->actingAs($petugas)
            ->get(route('kucing.index'))
            ->assertOk()
            ->assertSee('Milo')
            ->assertSee('Budi Santoso');
    }

    public function test_pencarian_kucing_berdasarkan_nama_dan_pemilik(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $budi = $this->buatPemilik(['nama' => 'Budi Santoso']);
        $siti = $this->buatPemilik(['nama' => 'Siti Aminah']);

        $this->buatKucing($budi, ['nama' => 'Milo']);
        $this->buatKucing($siti, ['nama' => 'Luna']);

        $this->actingAs($petugas)
            ->get(route('kucing.index', ['q' => 'Milo']))
            ->assertOk()
            ->assertSee('Milo')
            ->assertDontSee('Luna');

        $this->actingAs($petugas)
            ->get(route('kucing.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertSee('Milo')
            ->assertDontSee('Luna');
    }

    public function test_petugas_dapat_menambah_kucing(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik();

        $response = $this->actingAs($petugas)->post(route('kucing.store'), [
            'pemilik_id' => $pemilik->id,
            'nama' => 'Oreo',
            'ras' => 'Domestik',
            'umur' => 3,
            'jenis_kelamin' => 'jantan',
            'catatan_kesehatan' => 'Sehat',
        ]);

        $response->assertRedirect(route('kucing.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('kucing', [
            'pemilik_id' => $pemilik->id,
            'nama' => 'Oreo',
        ]);
    }

    public function test_validasi_form_kucing_berjalan(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $response = $this->actingAs($petugas)->post(route('kucing.store'), [
            'pemilik_id' => 999,
            'nama' => '',
            'umur' => -1,
            'jenis_kelamin' => 'lainnya',
        ]);

        $response->assertSessionHasErrors(['pemilik_id', 'nama', 'umur', 'jenis_kelamin']);
        $this->assertDatabaseCount('kucing', 0);
    }

    public function test_petugas_dapat_mengubah_kucing(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik();
        $kucing = $this->buatKucing($pemilik);

        $response = $this->actingAs($petugas)->put(route('kucing.update', $kucing), [
            'pemilik_id' => $pemilik->id,
            'nama' => 'Nama Baru',
            'ras' => 'Persia',
            'umur' => 4,
            'jenis_kelamin' => 'betina',
            'catatan_kesehatan' => null,
        ]);

        $response->assertRedirect(route('kucing.index'));
        $this->assertDatabaseHas('kucing', [
            'id' => $kucing->id,
            'nama' => 'Nama Baru',
        ]);
    }

    public function test_petugas_tidak_dapat_menghapus_kucing(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $kucing = $this->buatKucing($this->buatPemilik());

        $this->actingAs($petugas)
            ->delete(route('kucing.destroy', $kucing))
            ->assertForbidden();

        $this->assertDatabaseHas('kucing', ['id' => $kucing->id]);
    }

    public function test_admin_dapat_menghapus_kucing_tanpa_penitipan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kucing = $this->buatKucing($this->buatPemilik());

        $response = $this->actingAs($admin)->delete(route('kucing.destroy', $kucing));

        $response->assertRedirect(route('kucing.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('kucing', ['id' => $kucing->id]);
    }

    public function test_kucing_yang_masih_punya_penitipan_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kucing = $this->buatKucing($this->buatPemilik());
        $this->buatPenitipan($kucing);

        $response = $this->actingAs($admin)->delete(route('kucing.destroy', $kucing));

        $response->assertRedirect(route('kucing.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('kucing', ['id' => $kucing->id]);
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

    private function buatPenitipan(Kucing $kucing): Penitipan
    {
        $paket = PaketLayanan::create([
            'nama' => 'Reguler',
            'harga_per_hari' => 50000,
            'fasilitas' => 'Kandang standar',
        ]);

        return Penitipan::create([
            'kucing_id' => $kucing->id,
            'paket_layanan_id' => $paket->id,
            'tanggal_masuk' => now()->toDateString(),
            'tanggal_keluar' => now()->addDays(2)->toDateString(),
            'total_biaya' => 100000,
            'status' => 'dititipkan',
            'catatan' => null,
        ]);
    }
}
