<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisSampah::query();

        if ($request->filled('q')) {
            $query->where('nama_jenis', 'like', '%' . $request->q . '%');
        }

        $jenisSampahs = $query->orderBy('nama_jenis')->paginate(10)->withQueryString();

        return view('jenis_sampah.index', compact('jenisSampahs'));
    }

    public function create()
    {
        return view('jenis_sampah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:255',
            'satuan' => 'required|string|max:10',
            'harga_per_kg' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'keterangan' => 'nullable|string',
        ]);

        JenisSampah::create($validated);

        return redirect()->route('jenis-sampah.index')->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    public function edit(JenisSampah $jenisSampah)
    {
        return view('jenis_sampah.edit', compact('jenisSampah'));
    }

    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:255',
            'satuan' => 'required|string|max:10',
            'harga_per_kg' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
            'keterangan' => 'nullable|string',
        ]);

        $jenisSampah->update($validated);

        return redirect()->route('jenis-sampah.index')->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    public function destroy(JenisSampah $jenisSampah)
    {
        if ($jenisSampah->setoranDetails()->exists()) {
            return back()->with('error', 'Jenis sampah sudah pernah dipakai dalam transaksi, ubah status menjadi nonaktif saja.');
        }

        $jenisSampah->delete();

        return redirect()->route('jenis-sampah.index')->with('success', 'Jenis sampah berhasil dihapus.');
    }
}
