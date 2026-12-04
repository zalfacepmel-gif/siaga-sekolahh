@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-[#F7F2E9] py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">
                <p class="text-sm font-medium text-[#A17A4A]">
                    ADMINISTRATION SYSTEM
                </p>

                <h1 class="text-3xl font-bold text-[#392719] mt-1">
                    Laporan Pengaduan
                </h1>

                <p class="text-[#89745E] mt-2">
                    Rekapitulasi pengaduan kerusakan fasilitas sekolah.
                </p>
            </div>

            {{-- Filter Tanggal --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#EDE3D3] mb-8 print:hidden">

                <h2 class="font-bold text-lg text-[#392719] mb-4">
                    Filter Periode Laporan
                </h2>

                <form action="{{ route('admin.reports.index') }}" method="GET"
                    class="flex flex-col sm:flex-row gap-4 items-end">

                    <div class="w-full">
                        <label class="block text-sm font-medium text-[#684626] mb-2">
                            Tanggal Awal
                        </label>

                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="w-full rounded-lg border-[#DCCDB8] focus:border-[#A66B22] focus:ring-[#A66B22]">
                    </div>

                    <div class="w-full">
                        <label class="block text-sm font-medium text-[#684626] mb-2">
                            Tanggal Akhir
                        </label>

                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            class="w-full rounded-lg border-[#DCCDB8] focus:border-[#A66B22] focus:ring-[#A66B22]">
                    </div>

                    <button type="submit"
                        class="w-full sm:w-auto rounded-lg bg-[#78512E] px-6 py-3 text-sm font-semibold text-white hover:bg-[#553923] transition">
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                        class="w-full sm:w-auto text-center rounded-lg border border-[#DCCDB8] px-6 py-3 text-sm font-semibold text-[#684626] hover:bg-[#F7F2E9] transition">
                        Reset
                    </a>

                </form>

                @error('end_date')
                    <p class="text-red-600 text-sm mt-3">{{ $message }}</p>
                @enderror

                @error('start_date')
                    <p class="text-red-600 text-sm mt-3">{{ $message }}</p>
                @enderror

            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

                @php
                    $statistics = [
                        ['label' => 'Total Pengaduan', 'value' => $total, 'color' => '#392719'],
                        ['label' => 'Menunggu', 'value' => $waiting, 'color' => '#A66B22'],
                        ['label' => 'Diverifikasi', 'value' => $verified, 'color' => '#78512E'],
                        ['label' => 'Diproses', 'value' => $processing, 'color' => '#78512E'],
                        ['label' => 'Selesai', 'value' => $completed, 'color' => '#52633A'],
                        ['label' => 'Ditolak', 'value' => $rejected, 'color' => '#9B4938'],
                    ];
                @endphp

                @foreach ($statistics as $stat)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#EDE3D3]">
                        <p class="text-sm text-gray-500">
                            {{ $stat['label'] }}
                        </p>

                        <h2 class="text-3xl font-bold mt-2" style="color: {{ $stat['color'] }}">
                            {{ $stat['value'] }}
                        </h2>
                    </div>
                @endforeach

            </div>

            {{-- Tabel Laporan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-[#EDE3D3] overflow-hidden">

                <div
                    class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">

                    <div>
                        <h2 class="text-xl font-bold text-[#392719]">
                            Data Pengaduan
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Total {{ $total }} pengaduan ditemukan.
                        </p>
                    </div>

                    <button type="button" onclick="window.print()"
                        class="rounded-lg bg-[#78512E] px-5 py-3 text-sm font-semibold text-white hover:bg-[#553923] transition print:hidden">
                        Cetak Laporan
                    </button>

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
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($complaints as $complaint)
                                <tr class="hover:bg-[#FFFCF6]">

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
                                            class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$complaint->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($complaint->status) }}
                                        </span>
                                    </td>

                                </tr>
                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        Belum ada pengaduan pada periode ini.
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

    {{-- Pengaturan Cetak --}}

<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        body {
            background: white !important;
            font-size: 10pt !important;
        }

        nav, aside, header, footer {
            display: none !important;
        }

        button, a {
            display: none !important;
        }

        .min-h-screen {
            min-height: auto !important;
        }

        .max-w-7xl {
            max-width: 100% !important;
        }

        .px-4, .sm\:px-6, .lg\:px-8 {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .py-10 {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        .mb-8 {
            margin-bottom: 12px !important;
        }

        .p-6 {
            padding: 12px !important;
        }

        .rounded-2xl {
            border-radius: 8px !important;
        }

        table {
            width: 100% !important;
            font-size: 9pt !important;
        }

        th, td {
            padding: 8px !important;
        }

        tr {
            page-break-inside: avoid;
        }

        body, main {
            overflow: visible !important;
        }
    }
</style>

@endsection
