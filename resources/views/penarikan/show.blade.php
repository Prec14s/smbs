@extends('layouts.app')
@section('title', 'Detail Penarikan')

@section('content')
<div class="pixel-card p-6 max-w-xl">
    <p class="font-pixel text-xs text-[#1F5C43]">{{ $penarikan->kode_penarikan }}</p>
    <p class="text-sm text-[#3F5C4A] mt-1">{{ $penarikan->nasabah->nama }} ({{ $penarikan->nasabah->kode_nasabah }})</p>
    <p class="text-xs text-[#7C8B80] mt-1 mb-5">{{ $penarikan->tanggal->format('d/m/Y') }} • dicatat oleh {{ $penarikan->user->name ?? '-' }}</p>

    <div class="pixel-card p-4 bg-[#EEF3EE] mb-5">
        <div class="flex justify-between text-sm mb-1">
            <span class="text-[#3F5C4A]">Nominal</span>
            <span class="text-[#1F5C43] font-semibold">Rp {{ number_format($penarikan->nominal, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-[#3F5C4A]">Metode</span>
            <span class="text-[#1F5C43] font-semibold capitalize">{{ $penarikan->metode }}</span>
        </div>
    </div>

    @if ($penarikan->catatan)
        <p class="text-sm text-[#3F5C4A] mb-5"><span class="text-[#7C8B80]">Catatan:</span> {{ $penarikan->catatan }}</p>
    @endif

    <a href="{{ route('penarikan.index') }}" class="btn-pixel-outline">← Kembali</a>
</div>
@endsection
