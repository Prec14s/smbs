@extends('layouts.app')
@section('title', 'Penarikan Saldo Baru')

@section('content')
<div class="pixel-card p-6 max-w-xl">
    <form method="POST" action="{{ route('penarikan.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="label-pixel">Nasabah</label>
            <select name="nasabah_id" id="nasabah_id" class="input-pixel" required>
                <option value="">-- Pilih Nasabah --</option>
                @foreach ($nasabahs as $n)
                    <option value="{{ $n->id }}" data-saldo="{{ $n->saldo }}" @selected(old('nasabah_id')==$n->id)>{{ $n->kode_nasabah }} - {{ $n->nama }}</option>
                @endforeach
            </select>
            <p class="text-xs text-[#7C8B80] mt-2">Saldo tersedia: <span id="saldo-info" class="text-[#1F5C43] font-semibold">Rp 0</span></p>
        </div>
        <div>
            <label class="label-pixel">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Nominal Penarikan (Rp)</label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-[#7C8B80]">Rp</span>
                <input type="text" inputmode="numeric" id="nominal_display" class="input-pixel !pl-9" placeholder="0" autocomplete="off">
                <input type="hidden" name="nominal" id="nominal_hidden" value="{{ old('nominal') }}">
            </div>
        </div>
        <div>
            <label class="label-pixel">Metode</label>
            <select name="metode" class="input-pixel" required>
                <option value="tunai" @selected(old('metode')=='tunai')>Tunai</option>
                <option value="transfer" @selected(old('metode')=='transfer')>Transfer</option>
            </select>
        </div>
        <div>
            <label class="label-pixel">Catatan</label>
            <textarea name="catatan" rows="2" class="input-pixel">{{ old('catatan') }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Proses Penarikan</button>
            <a href="{{ route('penarikan.index') }}" class="btn-pixel-outline">Batal</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        bindRupiahInput('nominal_display', 'nominal_hidden');

        document.getElementById('nasabah_id').addEventListener('change', function() {
            const saldo = this.selectedOptions[0]?.dataset.saldo || 0;
            document.getElementById('saldo-info').textContent = 'Rp ' + Number(saldo).toLocaleString('id-ID');
        });
    });
</script>
@endsection
