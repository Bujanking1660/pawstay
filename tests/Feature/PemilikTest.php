<?php

namespace Tests\Feature;

use App\Models\Kucing;
use App\Models\Pemilik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemilikTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('pemilik.index'))->assertRedirect(route('login'));
    }

    public function test_daftar_pemilik_dapat_dibuka(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik(['nama' => 'Budi Santoso']);

        $this->actingAs($petugas)
            ->get(route('pemilik.index'))
            ->assertOk()
            ->assertSee('Budi Santoso');
    }

    public function test_pencarian_pemilik_berfungsi(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $this->buatPemilik(['nama' => 'Budi Santoso']);
        $this->buatPemilik(['nama' => 'Siti Aminah']);

        $this->actingAs($petugas)
            ->get(route('pemilik.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah');
    }

    public function test_petugas_dapat_menambah_pemilik(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $response = $this->actingAs($petugas)->post(route('pemilik.store'), [
            'nama' => 'Rudi Hartono',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Anggrek No. 8',
        ]);

        $response->assertRedirect(route('pemilik.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pemilik', ['nama' => 'Rudi Hartono']);
    }

    public function test_validasi_form_pemilik_berjalan(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $response = $this->actingAs($petugas)->post(route('pemilik.store'), [
            'nama' => '',
            'no_hp' => '123',
            'alamat' => '',
        ]);

        $response->assertSessionHasErrors(['nama', 'no_hp', 'alamat']);
        $this->assertDatabaseCount('pemilik', 0);
    }

    public function test_petugas_dapat_mengubah_pemilik(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik();

        $response = $this->actingAs($petugas)->put(route('pemilik.update', $pemilik), [
            'nama' => 'Nama Baru',
            'no_hp' => '081234567891',
            'alamat' => 'Alamat Baru',
        ]);

        $response->assertRedirect(route('pemilik.index'));
        $this->assertDatabaseHas('pemilik', [
            'id' => $pemilik->id,
            'nama' => 'Nama Baru',
        ]);
    }

    public function test_petugas_tidak_dapat_menghapus_pemilik(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pemilik = $this->buatPemilik();

        $this->actingAs($petugas)
            ->delete(route('pemilik.destroy', $pemilik))
            ->assertForbidden();

        $this->assertDatabaseHas('pemilik', ['id' => $pemilik->id]);
    }

    public function test_admin_dapat_menghapus_pemilik_tanpa_kucing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pemilik = $this->buatPemilik();

        $response = $this->actingAs($admin)->delete(route('pemilik.destroy', $pemilik));

        $response->assertRedirect(route('pemilik.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('pemilik', ['id' => $pemilik->id]);
    }

    public function test_pemilik_yang_masih_punya_kucing_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pemilik = $this->buatPemilik();

        Kucing::create([
            'pemilik_id' => $pemilik->id,
            'nama' => 'Milo',
            'ras' => 'Persia',
            'umur' => 2,
            'jenis_kelamin' => 'jantan',
        ]);

        $response = $this->actingAs($admin)->delete(route('pemilik.destroy', $pemilik));

        $response->assertRedirect(route('pemilik.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('pemilik', ['id' => $pemilik->id]);
    }

    private function buatPemilik(array $data = []): Pemilik
    {
        return Pemilik::create(array_merge([
            'nama' => 'Pemilik Contoh',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Contoh No. 1',
        ], $data));
    }
}
