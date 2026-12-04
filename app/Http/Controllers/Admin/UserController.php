<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    // Menampilkan daftar pengguna
    public function index()
    {
        $users = User::withCount('complaints')
            ->latest()
            ->get();

        return view('admin.users.index', compact('users'));
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        return view('admin.users.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:siswa,admin'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan form edit pengguna
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'role' => ['required', 'in:siswa,admin'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        // Admin tidak boleh mengubah role akun dirinya sendiri
        if ($user->id === Auth::id() && $validated['role'] !== $user->role) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        // Mencegah admin terakhir diturunkan menjadi siswa
        if ($user->role === 'admin' && $validated['role'] === 'siswa') {
            $jumlahAdmin = User::where('role', 'admin')->count();

            if ($jumlahAdmin <= 1) {
                return redirect()
                    ->route('admin.users.index')
                    ->with('error', 'Admin terakhir tidak dapat diubah menjadi siswa.');
            }
        }

        // Memperbarui informasi pengguna
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        // Password hanya diperbarui jika diisi
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function destroy(User $user)
    {
        // Mencegah admin menghapus akun sendiri
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        // Mencegah penghapusan admin terakhir
        if ($user->role === 'admin') {
            $jumlahAdmin = User::where('role', 'admin')->count();

            if ($jumlahAdmin <= 1) {
                return redirect()
                    ->route('admin.users.index')
                    ->with('error', 'Admin terakhir tidak dapat dihapus.');
            }
        }

        // Mencegah penghapusan pengguna yang masih memiliki data terkait
        if (
            $user->complaints()->exists() ||
            $user->verifiedComplaints()->exists() ||
            $user->complaintHistories()->exists()
        ) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki data pengaduan atau riwayat terkait.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
