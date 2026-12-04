@extends('layouts.admin')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-amber-950">
                Edit Fasilitas
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi fasilitas sekolah.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6">

            <form action="{{ route('admin.facilities.update', $facility->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Fasilitas
                        </label>

                        <input type="text" name="name" value="{{ old('name', $facility->name) }}"
                            class="w-full rounded-xl border-gray-300 focus:border-amber-600 focus:ring-amber-600">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kategori
                        </label>

                        <select name="category_id"
                            class="w-full rounded-xl border-gray-300 focus:border-amber-600 focus:ring-amber-600">

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $facility->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Lokasi
                        </label>

                        <input type="text" name="location" value="{{ old('location', $facility->location) }}"
                            class="w-full rounded-xl border-gray-300 focus:border-amber-600 focus:ring-amber-600">

                        @error('location')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kondisi Fasilitas
                        </label>

                        <select name="condition"
                            class="w-full rounded-xl border-gray-300 focus:border-amber-600 focus:ring-amber-600">

                            <option value="baik" {{ old('condition', $facility->condition) == 'baik' ? 'selected' : '' }}>
                                Baik
                            </option>

                            <option value="rusak ringan"
                                {{ old('condition', $facility->condition) == 'rusak ringan' ? 'selected' : '' }}>
                                Rusak Ringan
                            </option>

                            <option value="rusak berat"
                                {{ old('condition', $facility->condition) == 'rusak berat' ? 'selected' : '' }}>
                                Rusak Berat
                            </option>

                        </select>

                        @error('condition')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Keterangan
                        </label>

                        <textarea name="description" rows="4"
                            class="w-full rounded-xl border-gray-300 focus:border-amber-600 focus:ring-amber-600">{{ old('description', $facility->description) }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('admin.facilities.index') }}"
                        class="px-5 py-3 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-3 rounded-xl bg-amber-800 text-white font-semibold hover:bg-amber-900">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>
@endsection
