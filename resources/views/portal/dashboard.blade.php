@extends('layouts.portal')
@section('title', 'Ringkasan Saldo')

@section('content')
<div class="pixel-card p-6 mb-6">
    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">SALDO ANDA SAAT INI</p>
    <p class="text-4xl font-pixel text-[#1F5C43]">Rp {{ number_format($nasabah->saldo, 0, ',', '.') }}</p>
    <p class="text-sm text-[#3F5C4A] mt-3">{{ $nasabah->nama }} • {{ $nasabah->kode_nasabah }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">SETORAN BULAN INI</p>
        <p class="text-xl font-pixel text-[#1F5C43]">Rp {{ number_format($setoranBulanIni, 0, ',', '.') }}</p>
        <p class="text-xs text-[#7C8B80] mt-2">{{ number_format($beratBulanIni, 1) }} kg sampah terkumpul</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">STATUS KEANGGOTAAN</p>
        <p class="text-xl font-pixel text-[#1F5C43]">{{ strtoupper($nasabah->status) }}</p>
        <p class="text-xs text-[#7C8B80] mt-2">Bergabung sejak {{ $nasabah->tanggal_bergabung->format('d/m/Y') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="pixel-card p-5">
        <div class="flex items-center justify-between mb-4">
            <p class="font-pixel text-xs text-[#1F5C43]">SETORAN TERBARU</p>
            <a href="{{ route('portal.riwayat-setoran') }}" class="text-xs text-[#3F5C4A] underline">Lihat semua</a>
        </div>
        <table class="w-full table-pixel">
            <thead><tr><th>Tanggal</th><th>Berat</th><th>Nilai</th></tr></thead>
            <tbody>
                @forelse ($setoranTerbaru as $s)
                    <tr>
                        <td>{{ $s->tanggal->format('d/m/Y') }}</td>
                        <td>{{ number_format($s->total_berat, 1) }} kg</td>
                        <td>Rp {{ number_format($s->total_nilai, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-[#7C8B80] py-6">Belum ada setoran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pixel-card p-5">
        <div class="flex items-center justify-between mb-4">
            <p class="font-pixel text-xs text-[#1F5C43]">PENARIKAN TERBARU</p>
            <a href="{{ route('portal.riwayat-penarikan') }}" class="text-xs text-[#3F5C4A] underline">Lihat semua</a>
        </div>
        <table class="w-full table-pixel">
            <thead><tr><th>Tanggal</th><th>Nominal</th><th>Metode</th></tr></thead>
            <tbody>
                @forelse ($penarikanTerbaru as $pnk)
                    <tr>
                        <td>{{ $pnk->tanggal->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($pnk->nominal, 0, ',', '.') }}</td>
                        <td class="capitalize">{{ $pnk->metode }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-[#7C8B80] py-6">Belum ada penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
