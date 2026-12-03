<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel paket_layanan.
     */
    public function up(): void
    {
        Schema::create('paket_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->unsignedInteger('harga_per_hari');
            $table->text('fasilitas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel paket_layanan.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_layanan');
    }
};
