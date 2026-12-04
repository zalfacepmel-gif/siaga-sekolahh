@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Tambah Pengguna
            </h1>
            <p class="text-gray-500 mt-1">
                Tambahkan akun siswa atau admin baru.
            </p>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="space-y-5">

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lengkap
                        </label>

                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                            placeholder="Masukkan nama lengkap" required>

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                            placeholder="contoh@email.com" required>

                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                            Role Pengguna
                        </label>

                        <select id="role" name="role"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>
                                Siswa
                            </option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>
                        </select>

                        @error('role')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Password
                        </label>

                        <input type="password" id="password" name="password"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                            placeholder="Masukkan password" required>

                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                            Konfirmasi Password
                        </label>

                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                            placeholder="Ulangi password" required>
                    </div>

                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('admin.users.index') }}"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-amber-600 text-white hover:bg-amber-700 transition">
                        Simpan Pengguna
                    </button>

                </div>

            </form>

        </div>
    </div>
@endsection
