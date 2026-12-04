@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-[#F7F2E9] py-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">

                <div>
                    <p class="text-sm text-[#A17A4A] font-medium">
                        ADMINISTRATION SYSTEM
                    </p>

                    <h1 class="text-3xl font-bold text-[#392719] mt-1">
                        Dashboard Admin
                    </h1>

                    <p class="text-[#89745E] mt-2">
                        Selamat datang, Administrator Sekolah!
                    </p>
                </div>

                <div class="bg-white rounded-xl px-5 py-3 shadow-sm">
                    <p class="text-xs text-gray-500">Login sebagai</p>
                    <p class="font-semibold text-[#684626]">
                        {{ Auth::user()->name }}
                    </p>
                </div>

            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                {{-- Total --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#EDE3D3]">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Total Pengaduan</p>
                            <h2 class="text-3xl font-bold text-[#392719] mt-2">
                                {{ $total }}
                            </h2>
                        </div>

                        <div class="bg-[#F5E7D1] p-4 rounded-xl text-[#95652F]">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 12h6m-6 4h6" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Menunggu --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#EDE3D3]">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Menunggu</p>
                            <h2 class="text-3xl font-bold text-[#A66B22] mt-2">
                                {{ $waiting }}
                            </h2>
                        </div>

                        <div class="bg-[#F9EBC7] p-4 rounded-xl text-[#A66B22]">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="2" />
                                <path stroke-width="2" stroke-linecap="round" d="M12 7v5l3 2" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Diproses --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#EDE3D3]">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Diproses</p>
                            <h2 class="text-3xl font-bold text-[#78512E] mt-2">
                                {{ $processing }}
                            </h2>
                        </div>

                        <div class="bg-[#EFE2D0] p-4 rounded-xl text-[#78512E]">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Selesai --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#EDE3D3]">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Selesai</p>
                            <h2 class="text-3xl font-bold text-[#78512E] mt-2">
                                {{ $completed }}
                            </h2>
                        </div>

                        <div class="bg-[#F5E7C6] p-4 rounded-xl text-[#A66B22]">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>


            {{-- GRAFIK PENGADUAN --}}
            @php
                $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

                $maxMonthly = max(max($monthlyComplaints), 1);
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                {{-- Grafik --}}
                <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-[#E8DCCB]">

                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-lg font-bold text-[#382316]">
                                Statistik Pengaduan
                            </h2>
                            <p class="text-sm text-[#947E68]">
                                Jumlah pengaduan setiap bulan tahun {{ date('Y') }}
                            </p>
                        </div>

                        <span class="bg-[#F5E8D3] text-[#78512E] px-3 py-2 rounded-lg text-xs font-semibold">
                            {{ date('Y') }}
                        </span>
                    </div>

                    <div class="flex items-end justify-between gap-2 h-52 border-b border-l border-[#E8DCCB] px-2">

                        @foreach ($monthlyComplaints as $index => $count)
                            <div class="flex-1 h-full flex flex-col justify-end items-center gap-2">

                                <span class="text-xs font-semibold text-[#78512E]">
                                    {{ $count > 0 ? $count : '' }}
                                </span>

                                <div class="w-full max-w-10 rounded-t-lg bg-[#B77A36] hover:bg-[#E9B94E] transition-all"
                                    style="height: {{ $count > 0 ? max(($count / $maxMonthly) * 100, 5) : 0 }}%">
                                </div>

                                <span class="text-[10px] sm:text-xs text-[#947E68]">
                                    {{ $monthLabels[$index] }}
                                </span>

                            </div>
                        @endforeach

                    </div>

                </div>

                {{-- Pintasan --}}
                <div class="bg-[#382316] rounded-2xl p-6 text-white shadow-sm">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="bg-[#78512E] p-3 rounded-xl">
                            <svg class="w-6 h-6 text-[#E9B94E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 5v14m-7-7h14" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-bold">Menu Pintasan</h2>
                            <p class="text-xs text-[#D6C2A7]">
                                Akses cepat admin
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">

                        {{-- Kelola Pengaduan --}}
                        <a href="{{ route('admin.complaints.index') }}"
                            class="flex justify-between items-center p-3 rounded-xl bg-[#553923] hover:bg-[#78512E] transition">
                            <span class="text-sm">Kelola Pengaduan</span>
                            <span class="text-[#E9B94E]">→</span>
                        </a>

                        {{-- Kelola Fasilitas --}}
                        <a href="{{ route('admin.facilities.index') }}"
                            class="flex justify-between items-center p-3 rounded-xl bg-[#553923] hover:bg-[#78512E] transition">
                            <span class="text-sm">Kelola Fasilitas</span>
                            <span class="text-[#E9B94E]">→</span>
                        </a>


                        <a href="#"
                            class="flex justify-between items-center p-3 rounded-xl bg-[#553923] hover:bg-[#78512E] transition">
                            <span class="text-sm">Lihat Laporan</span>
                            <span class="text-[#E9B94E]">→</span>
                        </a>

                    </div>

                    <div class="mt-6 pt-5 border-t border-[#674A32]">
                        <p class="text-xs text-[#D6C2A7]">
                            Total pengaduan yang tercatat
                        </p>
                        <h3 class="text-3xl font-bold text-[#E9B94E] mt-1">
                            {{ $total }}
                        </h3>
                    </div>

                </div>

            </div>


            {{-- Tabel Pengaduan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-[#EDE3D3] overflow-hidden">

                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-[#392719]">
                        Pengaduan Terbaru
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Daftar pengaduan fasilitas sekolah yang masuk.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#F8F3EA] text-[#684626]">
                            <tr>
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">Judul</th>
                                <th class="px-6 py-4">Pelapor</th>
                                <th class="px-6 py-4">Fasilitas</th>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($latestComplaints as $complaint)
                                <tr class="hover:bg-[#FFFCF6] transition">

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-[#392719]">
                                        {{ $complaint->title }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $complaint->user->name ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $complaint->facility->name ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $complaint->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4">

                                        @php
                                            $statusColors = [
                                                'menunggu' => 'bg-[#FFF1C7] text-[#95620F]',
                                                'diverifikasi' => 'bg-[#F0E5D5] text-[#78512E]',
                                                'diproses' => 'bg-[#E8D8C2] text-[#684626]',
                                                'selesai' => 'bg-[#E5EAD8] text-[#52633A]',
                                                'ditolak' => 'bg-[#F4DFD8] text-[#9B4938]',
                                            ];
                                        @endphp

                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold
                                            {{ $statusColors[$complaint->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($complaint->status) }}
                                        </span>

                                    </td>


                                    {{-- Tombol Detail --}}
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.complaints.show', $complaint->id) }}"
                                            class="inline-block rounded-lg bg-[#A0522D] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#78512E]">
                                            Detail
                                        </a>
                                    </td>


                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">

                                        <p class="text-gray-500 font-medium">
                                            Belum ada pengaduan.
                                        </p>

                                        <p class="text-gray-400 text-xs mt-1">
                                            Pengaduan yang masuk akan muncul di sini.
                                        </p>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Footer --}}
            <div class="text-center text-sm text-[#A18C74] mt-8">
                © {{ date('Y') }} SIAGA SEKOLAH. Sistem Pengaduan Fasilitas Sekolah.
            </div>

        </div>

    </div>
@endsection
