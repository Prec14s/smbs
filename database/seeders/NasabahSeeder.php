<?php

namespace Database\Seeders;

use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NasabahSeeder extends Seeder
{
    public function run(): void
    {
        $nasabah = Nasabah::updateOrCreate(
            ['kode_nasabah' => 'NSB00001'],
            [
                'nama' => 'Budi Santoso',
                'nik' => '3401xxxxxxxxxxx',
                'alamat' => 'Jl. Melati No. 10',
                'rt_rw' => '02/05',
                'no_telepon' => '081234567890',
                'saldo' => 0,
                'status' => 'aktif',
                'tanggal_bergabung' => now()->subMonths(3),
            ]
        );

        User::updateOrCreate(
            ['email' => 'nasabah@smbs.test'],
            [
                'name' => $nasabah->nama,
                'password' => Hash::make('password'),
                'role' => 'nasabah',
                'nasabah_id' => $nasabah->id,
            ]
        );
    }
}
