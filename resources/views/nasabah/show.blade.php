@extends('layouts.app')
@section('title', 'Detail Nasabah')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
    <div class="pixel-card p-5 lg:col-span-1">
        <p class="font-pixel text-xs text-[#1F5C43] mb-4">{{ $nasabah->kode_nasabah }}</p>
        <p class="text-lg text-[#33392F] mb-1">{{ $nasabah->nama }}</p>
        <p class="text-sm text-[#7C8B80] mb-4">{{ $nasabah->no_telepon ?: '-' }}</p>
        <p class="text-sm text-[#3F5C4A]">{{ $nasabah->alamat ?: '-' }} {{ $nasabah->rt_rw }}</p>
        <div class="mt-4 pt-4 border-t border-[#EEF1EC]">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7C8B80]">SALDO SAAT INI</p>
            <p class="text-2xl font-pixel text-[#1F5C43] mt-2">Rp {{ number_format($nasabah->saldo, 0, ',', '.') }}</p>
        </div>
        <a href="{{ route('nasabah.edit', $nasabah) }}" class="btn-pixel-outline mt-5 w-full text-center">Ubah Data</a>
        @if (auth()->user()->isSuperAdmin() && ! $nasabah->user)
            <a href="{{ route('users.create', ['nasabah_id' => $nasabah->id]) }}" class="btn-pixel mt-3 w-full text-center">+ Buat Akun Portal</a>
        @elseif ($nasabah->user)
            <p class="text-xs text-[#7C8B80] mt-3 text-center">Sudah punya akun login: {{ $nasabah->user->email }}</p>
        @endif
    </div>

    <div class="lg:col-span-2 space-y-5">
        <div class="pixel-card p-5">
            <p class="font-pixel text-xs text-[#1F5C43] mb-4">RIWAYAT SETORAN TERAKHIR</p>
            <table class="w-full table-pixel">
                <thead><tr><th>Kode</th><th>Tanggal</th><th>Berat</th><th>Nilai</th></tr></thead>
                <tbody>
                    @forelse ($nasabah->setorans as $s)
                        <tr>
                            <td>{{ $s->kode_setoran }}</td>
                            <td>{{ $s->tanggal->format('d/m/Y') }}</td>
                            <td>{{ number_format($s->total_berat, 1) }} kg</td>
                            <td>Rp {{ number_format($s->total_nilai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-[#7C8B80] py-6">Belum ada setoran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pixel-card p-5">
            <p class="font-pixel text-xs text-[#1F5C43] mb-4">RIWAYAT PENARIKAN TERAKHIR</p>
            <table class="w-full table-pixel">
                <thead><tr><th>Kode</th><th>Tanggal</th><th>Nominal</th><th>Metode</th></tr></thead>
                <tbody>
                    @forelse ($nasabah->penarikans as $pnk)
                        <tr>
                            <td>{{ $pnk->kode_penarikan }}</td>
                            <td>{{ $pnk->tanggal->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($pnk->nominal, 0, ',', '.') }}</td>
                            <td class="capitalize">{{ $pnk->metode }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-[#7C8B80] py-6">Belum ada penarikan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<a href="{{ route('nasabah.index') }}" class="btn-pixel-outline">← Kembali</a>
@endsection
