@extends('layouts.app')
@section('title', 'Harga & Jenis Sampah')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari jenis sampah..." class="input-pixel w-64">
        <button type="submit" class="btn-pixel-outline">Cari</button>
    </form>
    @if (auth()->user()->isAdmin())
    <a href="{{ route('jenis-sampah.create') }}" class="btn-pixel text-center">+ Tambah Jenis</a>
    @endif
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Jenis Sampah</th><th>Satuan</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($jenisSampahs as $j)
                    <tr>
                        <td>{{ $j->nama_jenis }}</td>
                        <td>{{ $j->satuan }}</td>
                        <td>Rp {{ number_format($j->harga_per_kg, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge-pixel {{ $j->status == 'aktif' ? 'border-[#2F6F4E] text-[#2F6F4E]' : 'border-[#B3413E] text-[#B3413E]' }}">
                                {{ strtoupper($j->status) }}
                            </span>
                        </td>
                        <td class="space-x-2 whitespace-nowrap">
                            @if (auth()->user()->isAdmin())
                            <a href="{{ route('jenis-sampah.edit', $j) }}" class="text-xs text-[#3F5C4A] underline">Ubah</a>
                            <form action="{{ route('jenis-sampah.destroy', $j) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jenis sampah ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-[#B3413E] underline">Hapus</button>
                            </form>
                            @else
                            <span class="text-xs text-[#7C8B80] italic">Lihat Saja</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-[#7C8B80] py-8">Belum ada jenis sampah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $jenisSampahs->links() }}</div>
</div>
@endsection
