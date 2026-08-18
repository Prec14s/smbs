<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\Setoran;
use App\Models\SetoranDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SetoranController extends Controller
{
    public function index(Request $request)
    {
        $query = Setoran::with('nasabah');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('kode_setoran', 'like', "%{$q}%")
                ->orWhereHas('nasabah', fn ($n) => $n->where('nama', 'like', "%{$q}%"));
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        $setorans = $query->latest('tanggal')->latest('id')->paginate(10)->withQueryString();

        return view('setoran.index', compact('setorans'));
    }

    public function create()
    {
        $nasabahs = Nasabah::where('status', 'aktif')->orderBy('nama')->get();
        $jenisSampahs = JenisSampah::where('status', 'aktif')->orderBy('nama_jenis')->get();
        $kode = Setoran::generateKode();

        return view('setoran.create', compact('nasabahs', 'jenisSampahs', 'kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nasabah_id' => [
                'required',
                Rule::exists('nasabahs', 'id')->where('status', 'aktif'),
            ],
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.jenis_sampah_id' => [
                'required',
                Rule::exists('jenis_sampahs', 'id')->where('status', 'aktif'),
            ],
            'items.*.berat_kg' => 'required|numeric|min:0.01',
        ], [
            'nasabah_id.exists' => 'Nasabah yang dipilih tidak ditemukan atau dalam status nonaktif.',
            'items.*.jenis_sampah_id.exists' => 'Jenis sampah yang dipilih tidak ditemukan atau dalam status nonaktif.',
        ]);

        DB::transaction(function () use ($validated) {
            $totalBerat = 0;
            $totalNilai = 0;
            $details = [];

            foreach ($validated['items'] as $item) {
                $jenis = JenisSampah::findOrFail($item['jenis_sampah_id']);
                $subtotal = $jenis->harga_per_kg * $item['berat_kg'];

                $details[] = [
                    'jenis_sampah_id' => $jenis->id,
                    'berat_kg' => $item['berat_kg'],
                    'harga_per_kg' => $jenis->harga_per_kg,
                    'subtotal' => $subtotal,
                ];

                $totalBerat += $item['berat_kg'];
                $totalNilai += $subtotal;
            }

            $setoran = Setoran::create([
                'kode_setoran' => Setoran::generateKode(),
                'nasabah_id' => $validated['nasabah_id'],
                'user_id' => auth()->id(),
                'tanggal' => $validated['tanggal'],
                'total_berat' => $totalBerat,
                'total_nilai' => $totalNilai,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($details as $detail) {
                $setoran->details()->create($detail);
            }

            $nasabah = Nasabah::where('id', $validated['nasabah_id'])->lockForUpdate()->firstOrFail();
            $nasabah->increment('saldo', $totalNilai);
        });

        return redirect()->route('setoran.index')->with('success', 'Setoran sampah berhasil dicatat dan saldo nasabah bertambah.');
    }

    public function show(Setoran $setoran)
    {
        $setoran->load(['nasabah', 'user', 'details.jenisSampah']);

        return view('setoran.show', compact('setoran'));
    }

    public function destroy(Setoran $setoran)
    {
        DB::transaction(function () use ($setoran) {
            $nasabah = Nasabah::where('id', $setoran->nasabah_id)->lockForUpdate()->firstOrFail();

            if ($nasabah->saldo < $setoran->total_nilai) {
                throw ValidationException::withMessages([
                    'error' => 'Pembatalan setoran gagal: saldo nasabah saat ini tidak mencukupi.',
                ]);
            }

            $nasabah->decrement('saldo', $setoran->total_nilai);
            $setoran->details()->delete();
            $setoran->delete();
        });

        return redirect()->route('setoran.index')->with('success', 'Transaksi setoran dibatalkan, saldo nasabah disesuaikan.');
    }
}
