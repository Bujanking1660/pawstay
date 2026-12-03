<?php

namespace Tests\Feature;

use App\Models\Kucing;
use App\Models\PaketLayanan;
use App\Models\Pemilik;
use App\Models\Penitipan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaketLayananTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('paket-layanan.index'))->assertRedirect(route('login'));
    }

    public function test_petugas_tidak_dapat_mengakses_semua_route_paket(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $paket = $this->buatPaket();

        $this->actingAs($petugas)->get(route('paket-layanan.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('paket-layanan.create'))->assertForbidden();
        $this->actingAs($petugas)->post(route('paket-layanan.store'), [
            'nama' => 'Paket Baru',
            'harga_per_hari' => 10000,
        ])->assertForbidden();
        $this->actingAs($petugas)->get(route('paket-layanan.edit', $paket))->assertForbidden();
        $this->actingAs($petugas)->put(route('paket-layanan.update', $paket), [
            'nama' => 'Diubah',
            'harga_per_hari' => 20000,
        ])->assertForbidden();
        $this->actingAs($petugas)->delete(route('paket-layanan.destroy', $paket))->assertForbidden();

        $this->assertDatabaseHas('paket_layanan', ['id' => $paket->id, 'nama' => 'Reguler']);
    }

    public function test_admin_dapat_menambah_paket(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('paket-layanan.store'), [
            'nama' => 'Premium',
            'harga_per_hari' => 75000,
            'fasilitas' => 'Kandang luas',
        ]);

        $response->assertRedirect(route('paket-layanan.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('paket_layanan', ['nama' => 'Premium']);
    }

    public function test_validasi_form_paket_berjalan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('paket-layanan.store'), [
            'nama' => '',
            'harga_per_hari' => 0,
        ]);

        $response->assertSessionHasErrors(['nama', 'harga_per_hari']);
        $this->assertDatabaseCount('paket_layanan', 0);
    }

    public function test_admin_dapat_mengubah_paket_tanpa_konflik_nama_sendiri(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $paket = $this->buatPaket(['nama' => 'Reguler']);

        $response = $this->actingAs($admin)->put(route('paket-layanan.update', $paket), [
            'nama' => 'Reguler',
            'harga_per_hari' => 60000,
            'fasilitas' => 'Fasilitas baru',
        ]);

        $response->assertRedirect(route('paket-layanan.index'));
        $this->assertDatabaseHas('paket_layanan', [
            'id' => $paket->id,
            'nama' => 'Reguler',
            'harga_per_hari' => 60000,
        ]);
    }

    public function test_nama_paket_harus_unik_saat_update(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->buatPaket(['nama' => 'Reguler']);
        $premium = $this->buatPaket(['nama' => 'Premium']);

        $response = $this->actingAs($admin)->put(route('paket-layanan.update', $premium), [
            'nama' => 'Reguler',
            'harga_per_hari' => 75000,
        ]);

        $response->assertSessionHasErrors(['nama']);
        $this->assertDatabaseHas('paket_layanan', [
            'id' => $premium->id,
            'nama' => 'Premium',
        ]);
    }

    public function test_admin_dapat_menghapus_paket_tanpa_penitipan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $paket = $this->buatPaket();

        $response = $this->actingAs($admin)->delete(route('paket-layanan.destroy', $paket));

        $response->assertRedirect(route('paket-layanan.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('paket_layanan', ['id' => $paket->id]);
    }

    public function test_paket_yang_dipakai_penitipan_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $paket = $this->buatPaket();
        $this->buatPenitipan($paket);

        $response = $this->actingAs($admin)->delete(route('paket-layanan.destroy', $paket));

        $response->assertRedirect(route('paket-layanan.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('paket_layanan', ['id' => $paket->id]);
    }

    private function buatPaket(array $data = []): PaketLayanan
    {
        return PaketLayanan::create(array_merge([
            'nama' => 'Reguler',
            'harga_per_hari' => 50000,
            'fasilitas' => 'Kandang standar',
        ], $data));
    }

    private function buatPenitipan(PaketLayanan $paket): Penitipan
    {
        $pemilik = Pemilik::create([
            'nama' => 'Pemilik Contoh',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Contoh No. 1',
        ]);

        $kucing = Kucing::create([
            'pemilik_id' => $pemilik->id,
            'nama' => 'Kucing Contoh',
            'ras' => 'Persia',
            'umur' => 2,
            'jenis_kelamin' => 'jantan',
            'catatan_kesehatan' => null,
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
