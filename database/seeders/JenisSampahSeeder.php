<?php

namespace Database\Seeders;

use App\Models\JenisSampah;
use Illuminate\Database\Seeder;

class JenisSampahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_jenis' => 'Plastik PET (Botol)', 'harga_per_kg' => 3000],
            ['nama_jenis' => 'Plastik Kresek/Kantong', 'harga_per_kg' => 1000],
            ['nama_jenis' => 'Kertas/Koran', 'harga_per_kg' => 1500],
            ['nama_jenis' => 'Kardus', 'harga_per_kg' => 2000],
            ['nama_jenis' => 'Logam/Besi', 'harga_per_kg' => 4000],
            ['nama_jenis' => 'Kaleng Aluminium', 'harga_per_kg' => 8000],
            ['nama_jenis' => 'Kaca/Botol Beling', 'harga_per_kg' => 500],
            ['nama_jenis' => 'Minyak Jelantah', 'harga_per_kg' => 5000],
        ];

        foreach ($data as $item) {
            JenisSampah::updateOrCreate(
                ['nama_jenis' => $item['nama_jenis']],
                ['satuan' => 'kg', 'harga_per_kg' => $item['harga_per_kg'], 'status' => 'aktif']
            );
        }
    }
}
