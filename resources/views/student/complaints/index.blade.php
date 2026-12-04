@extends('layouts.student')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-bold text-amber-950">
                    Pengaduan Saya
                </h1>
                <p class="mt-2 text-gray-600">
                    Pantau laporan kerusakan fasilitas sekolah Anda.
                </p>
            </div>

            <a href="{{ route('siswa.complaints.create') }}"
                class="rounded-xl bg-amber-800 px-5 py-3 text-center font-semibold text-white shadow-sm hover:bg-amber-900">
                + Buat Pengaduan
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel Pengaduan --}}
        <div class="overflow-hidden rounded-2xl border border-amber-100 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="text-lg font-bold text-gray-800">
                    Riwayat Pengaduan
                </h2>
            </div>

            @if ($complaints->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-amber-50 text-amber-950">
                            <tr>
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">Judul</th>
                                <th class="px-6 py-4">Fasilitas</th>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Tingkat</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($complaints as $complaint)
                                <tr class="hover:bg-amber-50/50">

                                    <td class="px-6 py-4">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-gray-800">
                                        {{ $complaint->title }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $complaint->facility->name ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $complaint->created_at->format('d-m-Y') }}
                                    </td>

                                    <td class="px-6 py-4 capitalize">
                                        {{ $complaint->severity }}
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-6 py-4">
                                        @if ($complaint->status == 'menunggu')
                                            <span
                                                class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                                Menunggu
                                            </span>
                                        @elseif ($complaint->status == 'diverifikasi')
                                            <span
                                                class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">
                                                Diverifikasi
                                            </span>
                                        @elseif ($complaint->status == 'diproses')
                                            <span
                                                class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-800">
                                                Diproses
                                            </span>
                                        @elseif ($complaint->status == 'selesai')
                                            <span
                                                class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                Selesai
                                            </span>
                                        @elseif ($complaint->status == 'ditolak')
                                            <span
                                                class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Tombol Detail --}}
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('siswa.complaints.show', $complaint->id) }}"
                                            class="inline-block rounded-lg bg-amber-800 px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-900">
                                            Detail
                                        </a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <div class="text-5xl">📋</div>

                    <h3 class="mt-4 text-lg font-bold text-gray-800">
                        Belum Ada Pengaduan
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Anda belum pernah mengirim pengaduan kerusakan fasilitas.
                    </p>

                    <a href="{{ route('siswa.complaints.create') }}"
                        class="mt-5 inline-block rounded-lg bg-amber-800 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-900">
                        Buat Pengaduan Sekarang
                    </a>
                </div>
            @endif

        </div>
    </div>
@endsection
