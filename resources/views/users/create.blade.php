@extends('layouts.app')
@section('title', 'Tambah Akun Pengguna')

@section('content')
<div class="pixel-card p-6 max-w-xl">
    <form method="POST" action="{{ route('users.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="label-pixel">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Password</label>
            <input type="password" name="password" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Role</label>
            <select name="role" id="role" class="input-pixel" required>
                <option value="">-- Pilih Role --</option>
                <option value="petugas" @selected(old('role')=='petugas')>Petugas</option>
                <option value="admin" @selected(old('role')=='admin')>Admin</option>
                <option value="super_admin" @selected(old('role')=='super_admin')>Super Admin</option>
                <option value="nasabah" @selected(old('role', request('nasabah_id') ? 'nasabah' : null)=='nasabah')>Nasabah</option>
            </select>
            <p class="text-xs text-[#7C8B80] mt-2">Super Admin dapat mengelola seluruh akun. Nasabah hanya bisa melihat saldo & riwayat miliknya sendiri.</p>
        </div>
        <div id="nasabah-field" class="hidden">
            <label class="label-pixel">Tautkan ke Data Nasabah</label>
            <select name="nasabah_id" class="input-pixel">
                <option value="">-- Pilih Nasabah --</option>
                @foreach ($nasabahs as $n)
                    <option value="{{ $n->id }}" @selected(old('nasabah_id', request('nasabah_id'))==$n->id)>{{ $n->kode_nasabah }} - {{ $n->nama }}</option>
                @endforeach
            </select>
            <p class="text-xs text-[#7C8B80] mt-2">Hanya nasabah yang belum memiliki akun login yang muncul di daftar.</p>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Simpan</button>
            <a href="{{ route('users.index') }}" class="btn-pixel-outline">Batal</a>
        </div>
    </form>
</div>

<script>
const roleSelect = document.getElementById('role');
const nasabahField = document.getElementById('nasabah-field');
function toggleNasabahField() {
    nasabahField.classList.toggle('hidden', roleSelect.value !== 'nasabah');
}
roleSelect.addEventListener('change', toggleNasabahField);
toggleNasabahField();
</script>
@endsection
