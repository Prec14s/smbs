<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NasabahPortalController extends Controller
{
    public function dashboard(Request $request)
    {
        $nasabah = $request->user()->nasabah;

        $setoranBulanIni = $nasabah->setorans()
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('total_nilai');

        $beratBulanIni = $nasabah->setorans()
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('total_berat');

        $setoranTerbaru = $nasabah->setorans()->latest('tanggal')->latest('id')->limit(5)->get();
        $penarikanTerbaru = $nasabah->penarikans()->latest('tanggal')->latest('id')->limit(5)->get();

        return view('portal.dashboard', compact(
            'nasabah',
            'setoranBulanIni',
            'beratBulanIni',
            'setoranTerbaru',
            'penarikanTerbaru'
        ));
    }

    public function riwayatSetoran(Request $request)
    {
        $nasabah = $request->user()->nasabah;

        $setorans = $nasabah->setorans()
            ->with('details.jenisSampah')
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->sampai))
            ->latest('tanggal')->latest('id')
            ->paginate(10)->withQueryString();

        return view('portal.riwayat-setoran', compact('nasabah', 'setorans'));
    }

    public function riwayatPenarikan(Request $request)
    {
        $nasabah = $request->user()->nasabah;

        $penarikans = $nasabah->penarikans()
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->sampai))
            ->latest('tanggal')->latest('id')
            ->paginate(10)->withQueryString();

        return view('portal.riwayat-penarikan', compact('nasabah', 'penarikans'));
    }
}
