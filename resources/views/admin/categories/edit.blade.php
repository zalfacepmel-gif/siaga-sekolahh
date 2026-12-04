@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-amber-950">
                Edit Kategori
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui data kategori fasilitas sekolah.
            </p>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6">

            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-5">

                    {{-- Nama kategori --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Kategori
                        </label>

                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                            placeholder="Masukkan nama kategori"
                            class="w-full rounded-xl border-gray-300 focus:border-amber-800 focus:ring-amber-800">

                        @error('name')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Keterangan
                        </label>

                        <textarea name="description" id="description" rows="4" placeholder="Masukkan keterangan kategori"
                            class="w-full rounded-xl border-gray-300 focus:border-amber-800 focus:ring-amber-800">{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Tombol --}}
                <div class="flex items-center justify-end gap-3 mt-8">

                    <a href="{{ route('admin.categories.index') }}"
                        class="px-5 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition">
                        Kembali
                    </a>

                    <button type="submit"
                        class="px-5 py-3 rounded-xl bg-amber-800 text-white font-semibold hover:bg-amber-900 transition">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>
@endsection
