<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel penitipan.
     */
    public function up(): void
    {
        Schema::create('penitipan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kucing_id')->constrained('kucing')->restrictOnDelete();
            $table->foreignId('paket_layanan_id')->constrained('paket_layanan')->restrictOnDelete();
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar');
            $table->unsignedInteger('total_biaya');
            $table->enum('status', ['dititipkan', 'selesai', 'dibatalkan'])->default('dititipkan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel penitipan.
     */
    public function down(): void
    {
        Schema::dropIfExists('penitipan');
    }
};
