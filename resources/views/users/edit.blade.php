@extends('layouts.app')
@section('title', 'Ubah Akun Pengguna')

@section('content')
<div class="pixel-card p-6 max-w-xl">
    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="label-pixel">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input-pixel" required>
        </div>
        <div>
            <label class="label-pixel">Password Baru (opsional)</label>
            <input type="password" name="password" class="input-pixel" placeholder="Kosongkan jika tidak diubah">
        </div>
        <div>
            <label class="label-pixel">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="input-pixel">
        </div>
        <div>
            <label class="label-pixel">Role</label>
            <select name="role" id="role" class="input-pixel" required>
                <option value="petugas" @selected(old('role', $user->role)=='petugas')>Petugas</option>
                <option value="admin" @selected(old('role', $user->role)=='admin')>Admin</option>
                <option value="super_admin" @selected(old('role', $user->role)=='super_admin')>Super Admin</option>
                <option value="nasabah" @selected(old('role', $user->role)=='nasabah')>Nasabah</option>
            </select>
        </div>
        <div id="nasabah-field" class="hidden">
            <label class="label-pixel">Tautkan ke Data Nasabah</label>
            <select name="nasabah_id" class="input-pixel">
                <option value="">-- Pilih Nasabah --</option>
                @foreach ($nasabahs as $n)
                    <option value="{{ $n->id }}" @selected(old('nasabah_id', $user->nasabah_id)==$n->id)>{{ $n->kode_nasabah }} - {{ $n->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-pixel">Update</button>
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
