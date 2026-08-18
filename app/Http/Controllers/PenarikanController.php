<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Penarikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenarikanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penarikan::with('nasabah');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('kode_penarikan', 'like', "%{$q}%")
                ->orWhereHas('nasabah', fn ($n) => $n->where('nama', 'like', "%{$q}%"));
        }

        $penarikans = $query->latest('tanggal')->latest('id')->paginate(10)->withQueryString();

        return view('penarikan.index', compact('penarikans'));
    }

    public function create()
    {
        $nasabahs = Nasabah::where('status', 'aktif')->orderBy('nama')->get();
        $kode = Penarikan::generateKode();

        return view('penarikan.create', compact('nasabahs', 'kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nasabah_id' => [
                'required',
                Rule::exists('nasabahs', 'id')->where('status', 'aktif'),
            ],
            'tanggal' => 'required|date',
            'nominal' => 'required|numeric|min:1',
            'metode' => 'required|in:tunai,transfer',
            'catatan' => 'nullable|string',
        ], [
            'nasabah_id.exists' => 'Nasabah yang dipilih tidak ditemukan atau dalam status nonaktif.',
        ]);

        DB::transaction(function () use ($validated) {
            $nasabah = Nasabah::where('id', $validated['nasabah_id'])->lockForUpdate()->firstOrFail();

            if ($validated['nominal'] > $nasabah->saldo) {
                throw ValidationException::withMessages([
                    'nominal' => 'Nominal penarikan melebihi saldo nasabah (saldo saat ini: Rp ' . number_format($nasabah->saldo, 0, ',', '.') . ').',
                ]);
            }

            Penarikan::create([
                'kode_penarikan' => Penarikan::generateKode(),
                'nasabah_id' => $nasabah->id,
                'user_id' => auth()->id(),
                'tanggal' => $validated['tanggal'],
                'nominal' => $validated['nominal'],
                'metode' => $validated['metode'],
                'status' => 'disetujui',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $nasabah->decrement('saldo', $validated['nominal']);
        });

        return redirect()->route('penarikan.index')->with('success', 'Penarikan saldo berhasil diproses.');
    }

    public function show(Penarikan $penarikan)
    {
        $penarikan->load(['nasabah', 'user']);

        return view('penarikan.show', compact('penarikan'));
    }

    public function destroy(Penarikan $penarikan)
    {
        DB::transaction(function () use ($penarikan) {
            $nasabah = Nasabah::where('id', $penarikan->nasabah_id)->lockForUpdate()->firstOrFail();
            $nasabah->increment('saldo', $penarikan->nominal);
            $penarikan->delete();
        });

        return redirect()->route('penarikan.index')->with('success', 'Transaksi penarikan dibatalkan, saldo nasabah dikembalikan.');
    }
}
