@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        {{-- Header halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-amber-950">
                    Data Kategori
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola kategori fasilitas SMKN 1 Dukuhturi.
                </p>
            </div>

            <a href="{{ route('admin.categories.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-amber-800 text-white font-semibold hover:bg-amber-900 transition">
                + Tambah Kategori
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="p-4 rounded-xl bg-green-100 text-green-800 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-100 text-red-800 border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabel kategori --}}
        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">
                    Daftar Kategori Fasilitas
                </h2>

                <p class="text-sm text-gray-500">
                    Total {{ $categories->count() }} kategori terdaftar
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-amber-50 text-amber-950 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama Kategori</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4">Jumlah Fasilitas</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($categories as $category)
                            <tr class="hover:bg-amber-50/50 transition">

                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $category->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $category->description ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        {{ $category->facilities_count }} fasilitas
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                            class="px-3 py-2 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 font-medium">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 font-medium">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <p class="text-gray-500 font-medium">
                                        Belum ada data kategori.
                                    </p>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Klik tombol Tambah Kategori untuk memasukkan data.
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
