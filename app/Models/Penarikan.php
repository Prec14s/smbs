<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penarikan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_penarikan',
        'nasabah_id',
        'user_id',
        'tanggal',
        'nominal',
        'metode',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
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

    public static function generateKode(): string
    {
        $prefix = 'TRK' . now()->format('Ymd');
        $lastKode = self::where('kode_penarikan', 'like', $prefix . '%')
            ->orderByDesc('kode_penarikan')
            ->value('kode_penarikan');

        $number = $lastKode ? ((int) substr($lastKode, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
