<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Setoran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalNasabah = Nasabah::count();
        $nasabahAktif = Nasabah::where('status', 'aktif')->count();
        $totalSaldo = Nasabah::sum('saldo');
        $totalSetoranBulanIni = Setoran::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('total_nilai');
        $totalBeratBulanIni = Setoran::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('total_berat');
        $totalPenarikanBulanIni = Penarikan::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('nominal');

        $setoranTerbaru = Setoran::with('nasabah')->latest()->limit(5)->get();
        $penarikanTerbaru = Penarikan::with('nasabah')->latest()->limit(5)->get();
        $jenisSampahAktif = JenisSampah::where('status', 'aktif')->orderBy('nama_jenis')->get();

        return view('dashboard.index', compact(
            'totalNasabah',
            'nasabahAktif',
            'totalSaldo',
            'totalSetoranBulanIni',
            'totalBeratBulanIni',
            'totalPenarikanBulanIni',
            'setoranTerbaru',
            'penarikanTerbaru',
            'jenisSampahAktif'
        ));
    }
}
