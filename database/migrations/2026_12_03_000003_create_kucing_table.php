<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel kucing.
     */
    public function up(): void
    {
        Schema::create('kucing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemilik_id')->constrained('pemilik')->restrictOnDelete();
            $table->string('nama');
            $table->string('ras')->nullable();
            $table->unsignedTinyInteger('umur');
            $table->enum('jenis_kelamin', ['jantan', 'betina']);
            $table->text('catatan_kesehatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel kucing.
     */
    public function down(): void
    {
        Schema::dropIfExists('kucing');
    }
};
