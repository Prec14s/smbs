<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nasabah extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_nasabah',
        'nama',
        'nik',
        'alamat',
        'rt_rw',
        'no_telepon',
        'saldo',
        'status',
        'tanggal_bergabung',
    ];

    protected function casts(): array
    {
        return [
            'saldo' => 'decimal:2',
            'tanggal_bergabung' => 'date',
        ];
    }

    public function setorans(): HasMany
    {
        return $this->hasMany(Setoran::class);
    }

    public function penarikans(): HasMany
    {
        return $this->hasMany(Penarikan::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(User::class);
    }

    public static function generateKode(): string
    {
        $prefix = 'NSB';
        $lastKode = self::where('kode_nasabah', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('kode_nasabah');

        $number = ($lastKode && strlen($lastKode) > 3) ? ((int) substr($lastKode, 3)) + 1 : 1;

        return $prefix . str_pad((string) $number, 5, '0', STR_PAD_LEFT);
    }
}
