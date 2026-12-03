<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Halaman utama mengarahkan pengunjung ke halaman login.
     */
    public function test_halaman_utama_mengarahkan_ke_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    /**
     * Halaman login dapat dibuka tanpa autentikasi.
     */
    public function test_halaman_login_dapat_dibuka(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /**
     * Halaman dashboard tidak dapat diakses tanpa login.
     */
    public function test_halaman_home_butuh_login(): void
    {
        $response = $this->get('/home');

        $response->assertRedirect(route('login'));
    }
}
