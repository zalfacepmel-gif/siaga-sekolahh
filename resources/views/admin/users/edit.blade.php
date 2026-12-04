@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-amber-950">
                Edit Pengguna
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi akun pengguna.
            </p>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6">

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-5">

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lengkap
                        </label>

                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500" required>

                        @error('name')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500" required>

                        @error('email')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                            Role Pengguna
                        </label>

                        <select id="role" name="role"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500" required>
                            <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>
                                Siswa
                            </option>

                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>
                        </select>

                        @error('role')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Password Baru
                        </label>

                        <input type="password" id="password" name="password"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                            placeholder="Kosongkan jika tidak ingin mengubah password">

                        <p class="text-xs text-gray-500 mt-1">
                            Kosongkan jika password tidak ingin diubah.
                        </p>

                        @error('password')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                            Konfirmasi Password Baru
                        </label>

                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                            placeholder="Ulangi password baru">
                    </div>

                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('admin.users.index') }}"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-amber-700 text-white font-semibold hover:bg-amber-800 transition">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>
@endsection
