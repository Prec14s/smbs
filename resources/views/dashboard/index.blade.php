@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">TOTAL NASABAH</p>
        <p class="text-3xl font-pixel text-[#1F5C43]">{{ $totalNasabah }}</p>
        <p class="text-xs text-[#7C8B80] mt-2">{{ $nasabahAktif }} aktif</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">TOTAL SALDO</p>
        <p class="text-xl font-pixel text-[#1F5C43]">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</p>
        <p class="text-xs text-[#7C8B80] mt-2">Seluruh nasabah</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">SETORAN BULAN INI</p>
        <p class="text-xl font-pixel text-[#1F5C43]">Rp {{ number_format($totalSetoranBulanIni, 0, ',', '.') }}</p>
        <p class="text-xs text-[#7C8B80] mt-2">{{ number_format($totalBeratBulanIni, 1) }} kg terkumpul</p>
    </div>
    <div class="stat-card">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80] mb-2">PENARIKAN BULAN INI</p>
        <p class="text-xl font-pixel text-[#1F5C43]">Rp {{ number_format($totalPenarikanBulanIni, 0, ',', '.') }}</p>
        <p class="text-xs text-[#7C8B80] mt-2">Total pencairan saldo</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 pixel-card p-5">
        <p class="font-pixel text-xs text-[#1F5C43] mb-4">SETORAN TERBARU</p>
        <div class="overflow-x-auto">
            <table class="w-full table-pixel">
                <thead>
                    <tr><th>Kode</th><th>Nasabah</th><th>Tanggal</th><th>Nilai</th></tr>
                </thead>
                <tbody>
                    @forelse ($setoranTerbaru as $s)
                        <tr>
                            <td>{{ $s->kode_setoran }}</td>
                            <td>{{ $s->nasabah->nama }}</td>
                            <td>{{ $s->tanggal->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($s->total_nilai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-[#7C8B80] py-6">Belum ada data setoran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pixel-card p-5">
        <p class="font-pixel text-xs text-[#1F5C43] mb-4">HARGA SAMPAH AKTIF</p>
        <div class="space-y-3">
            @forelse ($jenisSampahAktif as $j)
                <div class="flex justify-between items-center border-b border-[#EEF1EC] pb-2">
                    <span class="text-sm text-[#33392F]">{{ $j->nama_jenis }}</span>
                    <span class="text-sm text-[#1F5C43] font-semibold">Rp {{ number_format($j->harga_per_kg, 0, ',', '.') }}/{{ $j->satuan }}</span>
                </div>
            @empty
                <p class="text-sm text-[#7C8B80]">Belum ada jenis sampah.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="pixel-card p-5 mt-5">
    <p class="font-pixel text-xs text-[#1F5C43] mb-4">PENARIKAN TERBARU</p>
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Kode</th><th>Nasabah</th><th>Tanggal</th><th>Nominal</th><th>Metode</th></tr>
            </thead>
            <tbody>
                @forelse ($penarikanTerbaru as $pnk)
                    <tr>
                        <td>{{ $pnk->kode_penarikan }}</td>
                        <td>{{ $pnk->nasabah->nama }}</td>
                        <td>{{ $pnk->tanggal->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($pnk->nominal, 0, ',', '.') }}</td>
                        <td class="capitalize">{{ $pnk->metode }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-[#7C8B80] py-6">Belum ada data penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
