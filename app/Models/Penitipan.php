<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penitipan extends Model
{
    use HasFactory;

    protected $table = 'penitipan';

    protected $fillable = [
        'kucing_id',
        'paket_layanan_id',
        'tanggal_masuk',
        'tanggal_keluar',
        'total_biaya',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
            'total_biaya' => 'integer',
        ];
    }

    public function kucing(): BelongsTo
    {
        return $this->belongsTo(Kucing::class);
    }

    public function paketLayanan(): BelongsTo
    {
        return $this->belongsTo(PaketLayanan::class);
    }

    /**
     * Hitung total biaya berdasarkan lama menginap dan harga paket.
     */
    public function hitungTotalBiaya(): int
    {
        $lama = max(1, (int) $this->tanggal_masuk->diffInDays($this->tanggal_keluar));

        return $lama * $this->paketLayanan->harga_per_hari;
    }
}
