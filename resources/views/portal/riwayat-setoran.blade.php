@extends('layouts.portal')
@section('title', 'Riwayat Setoran')

@section('content')
<form method="GET" class="flex flex-wrap gap-3 mb-5">
    <input type="date" name="dari" value="{{ request('dari') }}" class="input-pixel w-40">
    <input type="date" name="sampai" value="{{ request('sampai') }}" class="input-pixel w-40">
    <button type="submit" class="btn-pixel-outline">Filter</button>
</form>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Kode</th><th>Tanggal</th><th>Jenis Sampah</th><th>Total Berat</th><th>Total Nilai</th></tr>
            </thead>
            <tbody>
                @forelse ($setorans as $s)
                    <tr>
                        <td>{{ $s->kode_setoran }}</td>
                        <td>{{ $s->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $s->details->pluck('jenisSampah.nama_jenis')->join(', ') }}</td>
                        <td>{{ number_format($s->total_berat, 1) }} kg</td>
                        <td>Rp {{ number_format($s->total_nilai, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-[#7C8B80] py-8">Belum ada riwayat setoran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $setorans->links() }}</div>
</div>
@endsection
