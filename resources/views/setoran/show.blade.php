@extends('layouts.app')
@section('title', 'Detail Setoran')

@section('content')
<div class="pixel-card p-6 max-w-2xl">
    <div class="flex justify-between items-start mb-5">
        <div>
            <p class="font-pixel text-xs text-[#1F5C43]">{{ $setoran->kode_setoran }}</p>
            <p class="text-sm text-[#3F5C4A] mt-1">{{ $setoran->nasabah->nama }} ({{ $setoran->nasabah->kode_nasabah }})</p>
            <p class="text-xs text-[#7C8B80] mt-1">{{ $setoran->tanggal->format('d/m/Y') }} • dicatat oleh {{ $setoran->user->name ?? '-' }}</p>
        </div>
    </div>

    <table class="w-full table-pixel mb-5">
        <thead><tr><th>Jenis</th><th>Berat</th><th>Harga/kg</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach ($setoran->details as $d)
                <tr>
                    <td>{{ $d->jenisSampah->nama_jenis }}</td>
                    <td>{{ number_format($d->berat_kg, 2) }} kg</td>
                    <td>Rp {{ number_format($d->harga_per_kg, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pixel-card p-4 bg-[#EEF3EE] mb-5">
        <div class="flex justify-between text-sm mb-1">
            <span class="text-[#3F5C4A]">Total Berat</span>
            <span class="text-[#1F5C43] font-semibold">{{ number_format($setoran->total_berat, 2) }} kg</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-[#3F5C4A]">Total Nilai</span>
            <span class="text-[#1F5C43] font-semibold">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</span>
        </div>
    </div>

    @if ($setoran->catatan)
        <p class="text-sm text-[#3F5C4A] mb-5"><span class="text-[#7C8B80]">Catatan:</span> {{ $setoran->catatan }}</p>
    @endif

    <a href="{{ route('setoran.index') }}" class="btn-pixel-outline">← Kembali</a>
</div>
@endsection
