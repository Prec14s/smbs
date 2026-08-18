@extends('layouts.app')
@section('title', 'Data Nasabah')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / kode / telepon..." class="input-pixel w-64">
        <select name="status" class="input-pixel w-40">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status')=='aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status')=='nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="btn-pixel-outline">Cari</button>
    </form>
    <a href="{{ route('nasabah.create') }}" class="btn-pixel text-center">+ Tambah Nasabah</a>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr>
                    <th>Kode</th><th>Nama</th><th>Telepon</th><th>Saldo</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($nasabahs as $n)
                    <tr>
                        <td>{{ $n->kode_nasabah }}</td>
                        <td>{{ $n->nama }}</td>
                        <td>{{ $n->no_telepon ?: '-' }}</td>
                        <td>Rp {{ number_format($n->saldo, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge-pixel {{ $n->status == 'aktif' ? 'border-[#2F6F4E] text-[#2F6F4E]' : 'border-[#B3413E] text-[#B3413E]' }}">
                                {{ strtoupper($n->status) }}
                            </span>
                        </td>
                        <td class="space-x-2 whitespace-nowrap">
                            <a href="{{ route('nasabah.show', $n) }}" class="text-xs text-[#1F5C43] underline">Detail</a>
                            <a href="{{ route('nasabah.edit', $n) }}" class="text-xs text-[#3F5C4A] underline">Ubah</a>
                            @if (auth()->user()->isAdmin())
                            <form action="{{ route('nasabah.destroy', $n) }}" method="POST" class="inline" onsubmit="return confirm('Hapus nasabah ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-[#B3413E] underline">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-[#7C8B80] py-8">Belum ada data nasabah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $nasabahs->links() }}</div>
</div>
@endsection
