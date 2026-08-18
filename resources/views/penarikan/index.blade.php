@extends('layouts.app')
@section('title', 'Penarikan Saldo')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nasabah..." class="input-pixel w-64">
        <button type="submit" class="btn-pixel-outline">Cari</button>
    </form>
    <a href="{{ route('penarikan.create') }}" class="btn-pixel text-center">+ Penarikan Baru</a>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Kode</th><th>Nasabah</th><th>Tanggal</th><th>Nominal</th><th>Metode</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($penarikans as $pnk)
                    <tr>
                        <td>{{ $pnk->kode_penarikan }}</td>
                        <td>{{ $pnk->nasabah->nama }}</td>
                        <td>{{ $pnk->tanggal->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($pnk->nominal, 0, ',', '.') }}</td>
                        <td class="capitalize">{{ $pnk->metode }}</td>
                        <td class="space-x-2 whitespace-nowrap">
                            <a href="{{ route('penarikan.show', $pnk) }}" class="text-xs text-[#1F5C43] underline">Detail</a>
                            @if (auth()->user()->isAdmin())
                            <form action="{{ route('penarikan.destroy', $pnk) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan penarikan ini? Saldo nasabah akan dikembalikan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-[#B3413E] underline">Batalkan</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-[#7C8B80] py-8">Belum ada transaksi penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $penarikans->links() }}</div>
</div>
@endsection
