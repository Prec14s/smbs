@extends('layouts.app')
@section('title', 'Tambah Nasabah')

@section('content')
<div class="pixel-card p-6 max-w-2xl">
    <form method="POST" action="{{ route('nasabah.store') }}" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="label-pixel">Kode Nasabah</label>
                <input type="text" name="kode_nasabah" value="{{ old('kode_nasabah', $kode) }}" class="input-pixel" required>
            </div>
            <div>
                <label class="label-pixel">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="input-pixel" required>
            </div>
            <div>
                <label class="label-pixel">NIK</label>
                <input type="text" name="nik" value="{{ old('nik') }}" class="input-pixel">
            </div>
            <div>
                <label class="label-pixel">No. Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" class="input-pixel">
            </div>
            <div>
                <label class="label-pixel">RT/RW</label>
                <input type="text" name="rt_rw" value="{{ old('rt_rw') }}" class="input-pixel">
            </div>
            <div>
                <label class="label-pixel">Tanggal Bergabung</label>
                <input type="date" name="tanggal_bergabung" value="{{ old('tanggal_bergabung', date('Y-m-d')) }}" class="input-pixel" required>
            </div>
            <div class="md:col-span-2">
                <label class="label-pixel">Alamat</label>
                <textarea name="alamat" rows="3" class="input-pixel">{{ old('alamat') }}</textarea>
            </div>
            <div>
                <label class="label-pixel">Status</label>
                <select name="status" class="input-pixel" required>
                    <option value="aktif" @selected(old('status')=='aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status')=='nonaktif')>Nonaktif</option>
                </select>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Simpan</button>
            <a href="{{ route('nasabah.index') }}" class="btn-pixel-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
