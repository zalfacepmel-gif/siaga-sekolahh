@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        {{-- Header halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-amber-950">
                    Data Fasilitas
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola data fasilitas SMKN 1 Dukuhturi.
                </p>
            </div>

            <a href="{{ route('admin.facilities.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-amber-800 text-white font-semibold hover:bg-amber-900 transition">
                + Tambah Fasilitas
            </a>
        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="p-4 rounded-xl bg-green-100 text-green-800 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel fasilitas --}}
        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">
                    Daftar Fasilitas Sekolah
                </h2>
                <p class="text-sm text-gray-500">
                    Total {{ $facilities->count() }} fasilitas terdaftar
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-amber-50 text-amber-950 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama Fasilitas</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Lokasi</th>
                            <th class="px-6 py-4">Kondisi</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($facilities as $facility)
                            <tr class="hover:bg-amber-50/50 transition">

                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $facility->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $facility->category->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $facility->location }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($facility->condition === 'baik')
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Baik
                                        </span>
                                    @elseif ($facility->condition === 'rusak ringan')
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            Rusak Ringan
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Rusak Berat
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('admin.facilities.edit', $facility->id) }}"
                                            class="px-3 py-2 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.facilities.destroy', $facility->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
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
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="text-gray-500 font-medium">
                                        Belum ada data fasilitas.
                                    </p>
                                    <p class="text-sm text-gray-400 mt-1">
                                        Klik tombol Tambah Fasilitas untuk memasukkan data.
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
