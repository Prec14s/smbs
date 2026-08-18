@extends('layouts.app')
@section('title', 'Ubah Jenis Sampah')

@section('content')
<div class="pixel-card p-6 max-w-xl">
    <form method="POST" action="{{ route('jenis-sampah.update', $jenisSampah) }}" class="space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="label-pixel">Nama Jenis Sampah</label>
            <input type="text" name="nama_jenis" value="{{ old('nama_jenis', $jenisSampah->nama_jenis) }}" class="input-pixel" required>
        </div>
        <div class="grid grid-cols-2 gap-5">
            <div>
                <label class="label-pixel">Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan', $jenisSampah->satuan) }}" class="input-pixel" required>
            </div>
            <div>
                <label class="label-pixel">Harga per Kg (Rp)</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-[#7C8B80]">Rp</span>
                    <input type="text" inputmode="numeric" id="harga_display" class="input-pixel !pl-9" placeholder="0" autocomplete="off">
                    <input type="hidden" name="harga_per_kg" id="harga_hidden" value="{{ old('harga_per_kg', $jenisSampah->harga_per_kg) }}">
                </div>
            </div>
        </div>
        <div>
            <label class="label-pixel">Keterangan</label>
            <textarea name="keterangan" rows="2" class="input-pixel">{{ old('keterangan', $jenisSampah->keterangan) }}</textarea>
        </div>
        <div>
            <label class="label-pixel">Status</label>
            <select name="status" class="input-pixel" required>
                <option value="aktif" @selected(old('status', $jenisSampah->status)=='aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $jenisSampah->status)=='nonaktif')>Nonaktif</option>
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Update</button>
            <a href="{{ route('jenis-sampah.index') }}" class="btn-pixel-outline">Batal</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        bindRupiahInput('harga_display', 'harga_hidden');
    });
</script>
@endsection
