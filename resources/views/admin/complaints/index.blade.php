
@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    {{-- Judul halaman --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-amber-950">
                Data Pengaduan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola laporan kerusakan fasilitas dari siswa SMKN 1 Dukuhturi.
            </p>
        </div>

        <div class="rounded-lg bg-white px-5 py-3 shadow-sm border border-amber-100">
            <p class="text-sm text-gray-500">Total Pengaduan</p>
            <p class="text-2xl font-bold text-amber-800">
                {{ $complaints->count() }}
            </p>
        </div>
    </div>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel pengaduan --}}
    <div class="overflow-hidden rounded-xl border border-amber-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h2 class="font-bold text-gray-800">
                Daftar Laporan Siswa
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Berikut seluruh pengaduan yang telah dikirim siswa.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-amber-50 text-amber-950">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Judul Pengaduan</th>
                        <th class="px-5 py-4">Pelapor</th>
                        <th class="px-5 py-4">Fasilitas</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Tingkat</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($complaints as $complaint)
                        <tr class="hover:bg-amber-50/50">

                            <td class="px-5 py-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $complaint->title }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $complaint->user?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $complaint->facility?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $complaint->created_at->format('d-m-Y') }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($complaint->severity === 'ringan')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Ringan
                                    </span>
                                @elseif ($complaint->severity === 'sedang')
                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                        Sedang
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Berat
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if ($complaint->status === 'menunggu')
                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                        Menunggu
                                    </span>
                                @elseif ($complaint->status === 'diverifikasi')
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        Diverifikasi
                                    </span>
                                @elseif ($complaint->status === 'diproses')
                                    <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                                        Diproses
                                    </span>
                                @elseif ($complaint->status === 'selesai')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Selesai
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.complaints.show', $complaint->id) }}"
                                   class="inline-block rounded-lg bg-amber-800 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-900">
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="text-4xl">📋</div>
                                <p class="mt-3 font-semibold text-gray-700">
                                    Belum Ada Pengaduan
                                </p>
                                <p class="mt-1 text-sm text-gray-500">
                                    Pengaduan siswa akan muncul di halaman ini.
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
