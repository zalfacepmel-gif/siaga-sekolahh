
@extends('layouts.admin')

@section('content')

<div class="mx-auto max-w-5xl">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.complaints.index') }}"
           class="text-sm font-semibold text-amber-800 hover:text-amber-600">
            ← Kembali ke Data Pengaduan
        </a>

        <h1 class="mt-4 text-2xl font-bold text-amber-950">
            Detail Pengaduan
        </h1>

        <p class="mt-1 text-gray-600">
            Informasi lengkap laporan kerusakan fasilitas sekolah.
        </p>
    </div>

    {{-- Informasi Pengaduan --}}
    <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm">

        <h2 class="mb-5 border-b border-gray-100 pb-4 text-lg font-bold text-amber-950">
            Informasi Pengaduan
        </h2>

        <div class="grid gap-6 md:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Judul Pengaduan</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $complaint->title }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nama Pelapor</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $complaint->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Fasilitas</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $complaint->facility->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Lokasi</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $complaint->facility->location ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Pengaduan</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $complaint->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tingkat Kerusakan</p>
                <p class="mt-1 font-semibold capitalize text-gray-900">
                    {{ $complaint->severity }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>
                <p class="mt-1 font-semibold capitalize text-amber-800">
                    {{ $complaint->status }}
                </p>
            </div>

        </div>

        {{-- Deskripsi --}}
        <div class="mt-6 border-t border-gray-100 pt-5">
            <p class="text-sm text-gray-500">Deskripsi Kerusakan</p>

            <div class="mt-2 rounded-xl bg-amber-50 p-4 text-gray-800">
                {{ $complaint->description }}
            </div>
        </div>

        {{-- Foto --}}
        <div class="mt-6 border-t border-gray-100 pt-5">
            <p class="mb-3 text-sm font-semibold text-gray-700">
                Foto Kerusakan
            </p>

            @if ($complaint->photo)
                <img
                    src="{{ asset('storage/' . $complaint->photo) }}"
                    alt="Foto kerusakan fasilitas"
                    class="max-h-96 rounded-xl border border-gray-200 object-contain"
                >
            @else
                <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500">
                    Siswa tidak mengunggah foto.
                </p>
            @endif
        </div>

        {{-- Catatan Admin --}}
        <div class="mt-6 border-t border-gray-100 pt-5">
            <p class="text-sm text-gray-500">Catatan Admin</p>


{{-- Form Update Status --}}
<div class="mt-8 border-t border-gray-100 pt-6">

    <h2 class="mb-2 text-lg font-bold text-amber-950">
        Tindak Lanjut Pengaduan
    </h2>

    <p class="mb-5 text-sm text-gray-500">
        Perbarui status dan berikan catatan penanganan kepada siswa.
    </p>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.complaints.update', $complaint->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Status --}}
        <div class="mb-5">
            <label for="status"
                   class="mb-2 block font-semibold text-gray-800">
                Status Pengaduan
            </label>

            <select name="status" id="status"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-600 focus:ring-amber-600">

                <option value="menunggu"
                    {{ old('status', $complaint->status) == 'menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="diverifikasi"
                    {{ old('status', $complaint->status) == 'diverifikasi' ? 'selected' : '' }}>
                    Diverifikasi
                </option>

                <option value="diproses"
                    {{ old('status', $complaint->status) == 'diproses' ? 'selected' : '' }}>
                    Diproses
                </option>

                <option value="selesai"
                    {{ old('status', $complaint->status) == 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="ditolak"
                    {{ old('status', $complaint->status) == 'ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>

            </select>

            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Catatan Admin --}}
        <div class="mb-6">
            <label for="admin_note"
                   class="mb-2 block font-semibold text-gray-800">
                Catatan Admin
            </label>

            <textarea name="admin_note"
                      id="admin_note"
                      rows="4"
                      placeholder="Contoh: Kerusakan sudah diperiksa dan akan segera diperbaiki."
                      class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-600 focus:ring-amber-600">{{ old('admin_note', $complaint->admin_note) }}</textarea>

            @error('admin_note')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Simpan --}}
        <button type="submit"
                class="rounded-xl bg-amber-500 px-6 py-3 font-bold text-amber-950 shadow-sm transition hover:bg-amber-400">
            Simpan Perubahan →
        </button>

    </form>
</div>


            <p class="mt-2 rounded-xl bg-gray-50 p-4 text-gray-800">
                {{ $complaint->admin_note ?: 'Belum ada catatan dari admin.' }}
            </p>
        </div>

    </div>

</div>

@endsection
