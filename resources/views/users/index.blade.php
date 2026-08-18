@extends('layouts.app')
@section('title', 'Manajemen User')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email..." class="input-pixel w-64">
        <button type="submit" class="btn-pixel-outline">Cari</button>
    </form>
    <a href="{{ route('users.create') }}" class="btn-pixel text-center">+ Tambah Akun</a>
</div>

<div class="pixel-card p-5">
    <div class="overflow-x-auto">
        <table class="w-full table-pixel">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Role</th><th>Tertaut</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge-pixel
                                {{ $u->role === 'super_admin' ? 'border-[#A9812F] text-[#A9812F]' : ($u->role === 'admin' ? 'border-[#2F6F4E] text-[#2F6F4E]' : ($u->role === 'nasabah' ? 'border-[#3E7CB1] text-[#3E7CB1]' : 'border-[#1F5C43] text-[#1F5C43]')) }}">
                                {{ strtoupper(\App\Models\User::roleLabel($u->role)) }}
                            </span>
                        </td>
                        <td class="text-sm text-[#3F5C4A]">{{ $u->nasabah->nama ?? '-' }}</td>
                        <td class="space-x-2 whitespace-nowrap">
                            <a href="{{ route('users.edit', $u) }}" class="text-xs text-[#3F5C4A] underline">Ubah</a>
                            @if ($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-[#B3413E] underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-[#7C8B80] py-8">Belum ada akun pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
</div>
@endsection
