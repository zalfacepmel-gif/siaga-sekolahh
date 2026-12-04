
@extends('layouts.student')

@section('content')

<div class="mx-auto max-w-4xl">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('siswa.dashboard') }}"
           class="text-sm font-semibold text-amber-800 hover:text-amber-600">
            ← Kembali ke Dashboard
        </a>

        <h1 class="mt-4 text-3xl font-bold text-amber-950">
            Buat Pengaduan
        </h1>

        <p class="mt-2 text-gray-600">
            Laporkan kerusakan fasilitas sekolah agar segera ditindaklanjuti.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm md:p-8">

        <div class="mb-6 rounded-xl bg-amber-50 p-4">
            <p class="font-semibold text-amber-950">
                Informasi Pengaduan
            </p>
            <p class="mt-1 text-sm text-amber-800">
                Isi formulir dengan lengkap dan sertakan foto jika tersedia.
            </p>
        </div>

        <form action="{{ route('siswa.complaints.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- Fasilitas --}}
            <div class="mb-5">
                <label for="facility_id"
                       class="mb-2 block font-semibold text-gray-800">
                    Fasilitas Sekolah
                </label>

                <select name="facility_id" id="facility_id"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-600 focus:ring-amber-600">
                    <option value="">-- Pilih Fasilitas --</option>

                    @foreach ($facilities as $facility)
                        <option value="{{ $facility->id }}"
                            {{ old('facility_id') == $facility->id ? 'selected' : '' }}>
                            {{ $facility->name }} - {{ $facility->location }}
                        </option>
                    @endforeach
                </select>

                @error('facility_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @if ($facilities->isEmpty())
                    <p class="mt-2 text-sm text-red-600">
                        Belum ada data fasilitas. Silakan hubungi admin sekolah.
                    </p>
                @endif
            </div>

            {{-- Judul --}}
            <div class="mb-5">
                <label for="title"
                       class="mb-2 block font-semibold text-gray-800">
                    Judul Pengaduan
                </label>

                <input type="text"
                       name="title"
                       id="title"
                       value="{{ old('title') }}"
                       placeholder="Contoh: Kerusakan meja kelas"
                       class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-600 focus:ring-amber-600">

                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tingkat Kerusakan --}}
            <div class="mb-5">
                <label for="severity"
                       class="mb-2 block font-semibold text-gray-800">
                    Tingkat Kerusakan
                </label>

                <select name="severity" id="severity"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-600 focus:ring-amber-600">
                    <option value="">-- Pilih Tingkat Kerusakan --</option>
                    <option value="ringan" {{ old('severity') == 'ringan' ? 'selected' : '' }}>
                        Ringan
                    </option>
                    <option value="sedang" {{ old('severity') == 'sedang' ? 'selected' : '' }}>
                        Sedang
                    </option>
                    <option value="berat" {{ old('severity') == 'berat' ? 'selected' : '' }}>
                        Berat
                    </option>
                </select>

                @error('severity')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-5">
                <label for="description"
                       class="mb-2 block font-semibold text-gray-800">
                    Deskripsi Kerusakan
                </label>

                <textarea name="description"
                          id="description"
                          rows="5"
                          placeholder="Jelaskan kerusakan secara lengkap, termasuk lokasi dan kondisi fasilitas..."
                          class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-amber-600 focus:ring-amber-600">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Foto --}}
            <div class="mb-8">
                <label for="photo"
                       class="mb-2 block font-semibold text-gray-800">
                    Foto Kerusakan
                    <span class="font-normal text-gray-500">(Opsional)</span>
                </label>

                <input type="file"
                       name="photo"
                       id="photo"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full rounded-xl border border-gray-300 p-3">

                <p class="mt-2 text-xs text-gray-500">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </p>

                @error('photo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('siswa.dashboard') }}"
                   class="rounded-xl border border-gray-300 px-6 py-3 text-center font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-amber-500 px-6 py-3 font-bold text-amber-950 shadow-sm transition hover:bg-amber-400">
                    Kirim Pengaduan →
                </button>

            </div>

        </form>
    </div>
</div>

@endsection
