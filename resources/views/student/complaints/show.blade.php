
@extends('layouts.student')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('siswa.complaints.index') }}"
            class="text-sm font-semibold text-amber-800 hover:text-amber-600">
            ← Kembali ke Pengaduan Saya
        </a>

        <h1 class="mt-4 text-3xl font-bold text-amber-950">
            Detail Pengaduan
        </h1>

        <p class="mt-2 text-gray-600">
            Pantau perkembangan penanganan laporan kerusakan fasilitas.
        </p>
    </div>

    {{-- Informasi Pengaduan --}}
    <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <h2 class="text-xl font-bold text-amber-950">
                {{ $complaint->title }}
            </h2>

            <span class="rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold capitalize text-amber-900">
                {{ $complaint->status }}
            </span>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Fasilitas</p>
                <p class="mt-1 font-semibold">
                    {{ $complaint->facility->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Lokasi</p>
                <p class="mt-1 font-semibold">
                    {{ $complaint->facility->location ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Pengaduan</p>
                <p class="mt-1 font-semibold">
                    {{ $complaint->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tingkat Kerusakan</p>
                <p class="mt-1 font-semibold capitalize">
                    {{ $complaint->severity }}
                </p>
            </div>

        </div>

        <div class="mt-6 border-t border-gray-100 pt-5">
            <p class="text-sm text-gray-500">Deskripsi Kerusakan</p>
            <p class="mt-2 leading-relaxed text-gray-800">
                {{ $complaint->description }}
            </p>
        </div>

        {{-- Foto Kerusakan --}}
        @if ($complaint->photo)
            <div class="mt-6 border-t border-gray-100 pt-5">
                <p class="mb-3 font-semibold text-gray-800">
                    Foto Kerusakan
                </p>

                <img src="{{ asset('storage/' . $complaint->photo) }}"
                    alt="Foto kerusakan fasilitas"
                    class="max-h-96 rounded-xl border border-gray-200 object-contain">
            </div>
        @endif

        {{-- Catatan Admin --}}
        @if ($complaint->admin_note)
            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5">
                <h3 class="font-bold text-amber-950">
                    Catatan Admin
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-700">
                    {{ $complaint->admin_note }}
                </p>
            </div>
        @endif

    </div>

    {{-- Riwayat Perkembangan --}}
    <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm">

        <h2 class="text-xl font-bold text-amber-950">
            Riwayat Perkembangan
        </h2>

        <p class="mt-2 mb-7 text-sm text-gray-500">
            Berikut perjalanan penanganan pengaduan kamu.
        </p>

        @if ($complaint->histories->isNotEmpty())

            <div class="space-y-6">

                @foreach ($complaint->histories->sortBy('created_at') as $history)

                    <div class="flex gap-4">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-100 font-bold text-amber-900">
                            ✓
                        </div>

                        <div class="min-w-0 flex-1 pb-4">

                            <h3 class="font-bold capitalize text-amber-950">
                                {{ $history->new_status }}
                            </h3>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $history->created_at->format('d M Y, H:i') }}
                            </p>

                            @if ($history->user)
                                <p class="mt-1 text-xs text-gray-500">
                                    Oleh: {{ $history->user->name }}
                                </p>
                            @endif

                            @if ($history->note)
                                <div class="mt-3 rounded-xl bg-gray-50 p-3 text-sm text-gray-700">
                                    {{ $history->note }}
                                </div>
                            @endif

                        </div>
                    </div>

                @endforeach

            </div>

        @else

            <div class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500">
                Belum ada riwayat perkembangan pengaduan.
            </div>

        @endif

    </div>

</div>

@endsection
