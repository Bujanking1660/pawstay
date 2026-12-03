<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemilik extends Model
{
    use HasFactory;

    protected $table = 'pemilik';

    protected $fillable = [
        'nama',
        'no_hp',
        'alamat',
    ];

    public function kucing(): HasMany
    {
        return $this->hasMany(Kucing::class);
    }
}
