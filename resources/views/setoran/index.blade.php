@extends('layouts.app')
@section('title', 'Setoran Sampah')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nasabah..." class="input-pixel w-56">
        <input type="date" name="dari" value="{{ request('dari') }}" class="input-pixel w-40">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="input-pixel w-40">
        <button type="submit" class="btn-pixel-outline">Filter</button>
    </form>
    <a href="{{ route('setoran.create') }}" class="btn-pixel text-center">+ Setoran Baru</a>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Kode</th><th>Nasabah</th><th>Tanggal</th><th>Berat</th><th>Nilai</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($setorans as $s)
                    <tr>
                        <td>{{ $s->kode_setoran }}</td>
                        <td>{{ $s->nasabah->nama }}</td>
                        <td>{{ $s->tanggal->format('d/m/Y') }}</td>
                        <td>{{ number_format($s->total_berat, 1) }} kg</td>
                        <td>Rp {{ number_format($s->total_nilai, 0, ',', '.') }}</td>
                        <td class="space-x-2 whitespace-nowrap">
                            <a href="{{ route('setoran.show', $s) }}" class="text-xs text-[#1F5C43] underline">Detail</a>
                            @if (auth()->user()->isAdmin())
                            <form action="{{ route('setoran.destroy', $s) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan transaksi ini? Saldo nasabah akan disesuaikan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-[#B3413E] underline">Batalkan</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-[#7C8B80] py-8">Belum ada transaksi setoran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $setorans->links() }}</div>
</div>
@endsection
