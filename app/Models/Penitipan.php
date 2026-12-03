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
}
