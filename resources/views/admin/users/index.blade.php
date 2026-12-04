@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        {{-- Header halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-amber-950">
                    Data Pengguna
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola akun Admin dan Siswa SMKN 1 Dukuhturi.
                </p>
            </div>

            {{-- Tombol tambah pengguna --}}
            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-amber-700 text-white rounded-xl font-semibold hover:bg-amber-800 transition shadow-sm">
                <span class="text-lg">+</span>
                Tambah Pengguna
            </a>
        </div>

        {{-- Pesan berhasil --}}
        @if (session('success'))
            <div class="p-4 rounded-xl bg-green-100 text-green-800 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-100 text-red-800 border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabel pengguna --}}
        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">
                    Daftar Pengguna
                </h2>
                <p class="text-sm text-gray-500">
                    Total {{ $users->count() }} pengguna terdaftar
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-amber-50 text-amber-950 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Jumlah Pengaduan</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($users as $user)
                            <tr class="hover:bg-amber-50/50 transition">

                                {{-- Nomor --}}
                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Nama --}}
                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $user->name }}
                                </td>

                                {{-- Email --}}
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $user->email }}
                                </td>

                                {{-- Role --}}
                                <td class="px-6 py-4">
                                    @if ($user->role === 'admin')
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            Admin
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            Siswa
                                        </span>
                                    @endif
                                </td>

                                {{-- Jumlah pengaduan --}}
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                        {{ $user->complaints_count }} pengaduan
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                            class="px-3 py-2 bg-amber-100 text-amber-800 rounded-lg font-semibold hover:bg-amber-200 transition">
                                            Edit
                                        </a>

                                        {{-- Hapus --}}
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="px-3 py-2 bg-red-100 text-red-700 rounded-lg font-semibold hover:bg-red-200 transition">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="text-gray-500 font-medium">
                                        Belum ada data pengguna.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
