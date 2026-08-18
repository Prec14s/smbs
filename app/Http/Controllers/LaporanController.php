<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Setoran;
use App\Models\SetoranDetail;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->endOfMonth()->format('Y-m-d'));

        $setoranQuery = Setoran::whereBetween('tanggal', [$dari, $sampai]);
        $penarikanQuery = Penarikan::whereBetween('tanggal', [$dari, $sampai]);

        $totalSetoran = (clone $setoranQuery)->sum('total_nilai');
        $totalBerat = (clone $setoranQuery)->sum('total_berat');
        $totalPenarikan = (clone $penarikanQuery)->sum('nominal');
        $jumlahTransaksiSetoran = (clone $setoranQuery)->count();
        $jumlahTransaksiPenarikan = (clone $penarikanQuery)->count();
        $totalSaldoNasabah = Nasabah::sum('saldo');

        $rekapPerJenis = SetoranDetail::query()
            ->join('setorans', 'setorans.id', '=', 'setoran_details.setoran_id')
            ->join('jenis_sampahs', 'jenis_sampahs.id', '=', 'setoran_details.jenis_sampah_id')
            ->whereBetween('setorans.tanggal', [$dari, $sampai])
            ->selectRaw('jenis_sampahs.nama_jenis, SUM(setoran_details.berat_kg) as total_berat, SUM(setoran_details.subtotal) as total_nilai')
            ->groupBy('jenis_sampahs.nama_jenis')
            ->orderByDesc('total_nilai')
            ->get();

        $rekapPerNasabah = Setoran::whereBetween('tanggal', [$dari, $sampai])
            ->join('nasabahs', 'nasabahs.id', '=', 'setorans.nasabah_id')
            ->selectRaw('nasabahs.nama, COUNT(setorans.id) as jumlah_transaksi, SUM(setorans.total_berat) as total_berat, SUM(setorans.total_nilai) as total_nilai')
            ->groupBy('nasabahs.id', 'nasabahs.nama')
            ->orderByDesc('total_nilai')
            ->limit(10)
            ->get();

        return view('laporan.index', compact(
            'dari',
            'sampai',
            'totalSetoran',
            'totalBerat',
            'totalPenarikan',
            'jumlahTransaksiSetoran',
            'jumlahTransaksiPenarikan',
            'totalSaldoNasabah',
            'rekapPerJenis',
            'rekapPerNasabah'
        ));
    }
}
