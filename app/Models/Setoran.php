<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setoran extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_setoran',
        'nasabah_id',
        'user_id',
        'tanggal',
        'total_berat',
        'total_nilai',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total_berat' => 'decimal:2',
            'total_nilai' => 'decimal:2',
        ];
    }

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(SetoranDetail::class);
    }

    public static function generateKode(): string
    {
        $prefix = 'STR' . now()->format('Ymd');
        $lastKode = self::where('kode_setoran', 'like', $prefix . '%')
            ->orderByDesc('kode_setoran')
            ->value('kode_setoran');

        $number = $lastKode ? ((int) substr($lastKode, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
