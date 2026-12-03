<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kucing extends Model
{
    use HasFactory;

    protected $table = 'kucing';

    protected $fillable = [
        'pemilik_id',
        'nama',
        'ras',
        'umur',
        'jenis_kelamin',
        'catatan_kesehatan',
    ];

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class);
    }

    public function penitipan(): HasMany
    {
        return $this->hasMany(Penitipan::class);
    }
}
