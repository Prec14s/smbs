<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('nasabah');

        if ($request->filled('q')) {
            $query->where(function ($sub) use ($request) {
                $sub->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('email', 'like', '%'.$request->q.'%');
            });
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        // Hanya nasabah yang belum punya akun login yang bisa ditautkan.
        $nasabahs = Nasabah::whereDoesntHave('user')->orderBy('nama')->get();

        return view('users.create', compact('nasabahs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['super_admin', 'admin', 'petugas', 'nasabah'])],
            'nasabah_id' => ['nullable', 'exists:nasabahs,id', 'unique:users,nasabah_id'],
        ]);

        if ($validated['role'] === 'nasabah' && empty($validated['nasabah_id'])) {
            throw ValidationException::withMessages([
                'nasabah_id' => 'Pilih data nasabah yang akan ditautkan ke akun ini.',
            ]);
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'nasabah_id' => $validated['role'] === 'nasabah' ? $validated['nasabah_id'] : null,
        ]);

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $nasabahs = Nasabah::whereDoesntHave('user')
            ->orWhere('id', $user->nasabah_id)
            ->orderBy('nama')->get();

        return view('users.edit', compact('user', 'nasabahs'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => ['required', Rule::in(['super_admin', 'admin', 'petugas', 'nasabah'])],
            'nasabah_id' => ['nullable', 'exists:nasabahs,id', Rule::unique('users', 'nasabah_id')->ignore($user->id)],
        ]);

        if ($validated['role'] === 'nasabah' && empty($validated['nasabah_id'])) {
            throw ValidationException::withMessages([
                'nasabah_id' => 'Pilih data nasabah yang akan ditautkan ke akun ini.',
            ]);
        }

        if ($user->isSuperAdmin() && $validated['role'] !== 'super_admin' && User::where('role', 'super_admin')->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Tidak dapat mengubah role. Minimal harus ada 1 akun Super Admin.',
            ]);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->nasabah_id = $validated['role'] === 'nasabah' ? $validated['nasabah_id'] : null;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isSuperAdmin() && User::where('role', 'super_admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus. Minimal harus ada 1 akun Super Admin.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
