<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_diizinkan_melewati_gate_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->assertTrue(Gate::forUser($admin)->allows('admin'));
    }

    public function test_petugas_tidak_diizinkan_melewati_gate_admin(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->assertFalse(Gate::forUser($petugas)->allows('admin'));
    }
}
