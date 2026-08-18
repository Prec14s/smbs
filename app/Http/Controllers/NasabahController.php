<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    public function index(Request $request)
    {
        $query = Nasabah::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_nasabah', 'like', "%{$q}%")
                    ->orWhere('no_telepon', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $nasabahs = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('nasabah.index', compact('nasabahs'));
    }

    public function create()
    {
        $kode = Nasabah::generateKode();

        return view('nasabah.create', compact('kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_nasabah' => 'required|string|unique:nasabahs,kode_nasabah',
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'rt_rw' => 'nullable|string|max:20',
            'no_telepon' => 'nullable|string|max:20',
            'tanggal_bergabung' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Nasabah::create($validated);

        return redirect()->route('nasabah.index')->with('success', 'Data nasabah berhasil ditambahkan.');
    }

    public function show(Nasabah $nasabah)
    {
        $nasabah->load(['setorans' => fn ($q) => $q->latest()->limit(10), 'penarikans' => fn ($q) => $q->latest()->limit(10), 'user']);

        return view('nasabah.show', compact('nasabah'));
    }

    public function edit(Nasabah $nasabah)
    {
        return view('nasabah.edit', compact('nasabah'));
    }

    public function update(Request $request, Nasabah $nasabah)
    {
        $validated = $request->validate([
            'kode_nasabah' => 'required|string|unique:nasabahs,kode_nasabah,' . $nasabah->id,
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'rt_rw' => 'nullable|string|max:20',
            'no_telepon' => 'nullable|string|max:20',
            'tanggal_bergabung' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $nasabah->update($validated);

        return redirect()->route('nasabah.index')->with('success', 'Data nasabah berhasil diperbarui.');
    }

    public function destroy(Nasabah $nasabah)
    {
        if ($nasabah->saldo > 0) {
            return back()->with('error', 'Nasabah masih memiliki saldo, tidak dapat dihapus.');
        }

        $nasabah->delete();

        return redirect()->route('nasabah.index')->with('success', 'Data nasabah berhasil dihapus.');
    }
}
