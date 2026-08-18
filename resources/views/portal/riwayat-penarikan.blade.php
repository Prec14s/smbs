@extends('layouts.portal')
@section('title', 'Riwayat Penarikan')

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
                <tr><th>Kode</th><th>Tanggal</th><th>Nominal</th><th>Metode</th></tr>
            </thead>
            <tbody>
                @forelse ($penarikans as $pnk)
                    <tr>
                        <td>{{ $pnk->kode_penarikan }}</td>
                        <td>{{ $pnk->tanggal->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($pnk->nominal, 0, ',', '.') }}</td>
                        <td class="capitalize">{{ $pnk->metode }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-[#7C8B80] py-8">Belum ada riwayat penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $penarikans->links() }}</div>
</div>
@endsection
