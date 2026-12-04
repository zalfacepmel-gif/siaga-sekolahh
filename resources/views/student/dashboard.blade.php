@extends('layouts.student')

@section('content')
    <div class="space-y-8">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">

            <div>
                <p class="text-sm text-[#A17A4A] font-semibold">
                    STUDENT PORTAL
                </p>

                <h1 class="text-3xl font-bold text-[#382316] mt-1">
                    Halo, {{ Auth::user()->name }}! 👋
                </h1>

                <p class="text-[#89745E] mt-2">
                    Selamat datang di SIAGA SEKOLAH.
                </p>
            </div>

            <a href="{{ route('siswa.complaints.create') }}"
                class="bg-[#382316] hover:bg-[#78512E] text-white px-6 py-3 rounded-xl font-semibold shadow-md transition text-center">

                + Buat Pengaduan

            </a>

        </div>

        {{-- INFORMASI --}}
        <div class="bg-[#382316] rounded-2xl p-6 md:p-8 text-white relative overflow-hidden">

            <div class="relative z-10 max-w-xl">

                <p class="text-[#E9B94E] font-semibold text-sm">
                    PEDULI FASILITAS SEKOLAH
                </p>

                <h2 class="text-2xl md:text-3xl font-bold mt-3">
                    Bersama Menjaga Fasilitas Sekolah
                </h2>

                <p class="text-[#E8D8C3] mt-3 text-sm leading-relaxed">
                    Temukan fasilitas yang rusak? Laporkan kepada kami
                    agar segera ditindaklanjuti oleh pihak sekolah.
                </p>

                <a href="{{ route('siswa.complaints.create') }}"
                    class="inline-block mt-5 bg-[#E9B94E] hover:bg-[#F4CD72] text-[#382316] font-bold px-5 py-3 rounded-xl transition">

                    Laporkan Kerusakan →

                </a>

            </div>

        </div>

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            <div class="bg-white border border-[#E8DCCB] rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-[#89745E]">Total Pengaduan</p>
                <h2 class="text-3xl font-bold text-[#382316] mt-3">
                    {{ $total }}
                </h2>
            </div>

            <div class="bg-white border border-[#E8DCCB] rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-[#89745E]">Menunggu</p>
                <h2 class="text-3xl font-bold text-[#A66B22] mt-3">
                    {{ $waiting }}
                </h2>
            </div>

            <div class="bg-white border border-[#E8DCCB] rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-[#89745E]">Diproses</p>
                <h2 class="text-3xl font-bold text-[#78512E] mt-3">
                    {{ $processing }}
                </h2>
            </div>

            <div class="bg-white border border-[#E8DCCB] rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-[#89745E]">Selesai</p>
                <h2 class="text-3xl font-bold text-[#78512E] mt-3">
                    {{ $completed }}
                </h2>
            </div>

        </div>

        {{-- PENGADUAN TERBARU --}}
        <div class="bg-white rounded-2xl border border-[#E8DCCB] shadow-sm overflow-hidden">

            <div class="p-6 border-b border-[#E8DCCB] flex justify-between items-center">

                <div>
                    <h2 class="text-xl font-bold text-[#382316]">
                        Pengaduan Terbaru
                    </h2>

                    <p class="text-sm text-[#89745E] mt-1">
                        Pantau perkembangan laporanmu.
                    </p>
                </div>

                <a href="{{ route('siswa.complaints.index') }}"
                    class="text-sm text-[#95652F] font-semibold hover:underline">
                    Lihat Semua →
                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-[#F8F3EA] text-[#684626]">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Judul Pengaduan</th>
                            <th class="px-6 py-4">Fasilitas</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($complaints as $complaint)
                            @php
                                $colors = [
                                    'menunggu' => 'bg-[#FFF1C7] text-[#95620F]',
                                    'diproses' => 'bg-[#E8D8C2] text-[#684626]',
                                    'selesai' => 'bg-[#E5EAD8] text-[#52633A]',
                                    'ditolak' => 'bg-[#F4DFD8] text-[#9B4938]',
                                ];
                            @endphp

                            <tr class="hover:bg-[#FFFCF6]">

                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-[#382316]">
                                    {{ $complaint->title }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $complaint->facility->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $complaint->created_at->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $colors[$complaint->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($complaint->status) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-12 text-gray-500">
                                    Belum ada pengaduan.
                                    <p class="text-xs mt-2">
                                        Yuk, laporkan kerusakan fasilitas sekolah!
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
