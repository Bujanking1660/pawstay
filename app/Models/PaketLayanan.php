<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLayanan extends Model
{
    use HasFactory;

    protected $table = 'paket_layanan';

    protected $fillable = [
        'nama',
        'harga_per_hari',
        'fasilitas',
    ];

    public function penitipan(): HasMany
    {
        return $this->hasMany(Penitipan::class);
    }
}
