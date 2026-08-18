<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSampah extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_jenis',
        'satuan',
        'harga_per_kg',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_kg' => 'decimal:2',
        ];
    }

    public function setoranDetails(): HasMany
    {
        return $this->hasMany(SetoranDetail::class);
    }
}
