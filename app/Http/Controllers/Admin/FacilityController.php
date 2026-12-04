<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Category;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    // Menampilkan semua fasilitas
    public function index()
    {
        $facilities = Facility::with('category')
            ->latest()
            ->get();

        return view('admin.facilities.index', compact('facilities'));
    }

    // Menampilkan form tambah fasilitas
    public function create()
    {
        $categories = Category::all();

        return view('admin.facilities.create', compact('categories'));
    }

    // Menyimpan fasilitas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'description' => 'nullable|string',
            'condition' => 'required|in:baik,rusak ringan,rusak berat',
        ]);

        Facility::create($validated);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Facility $facility)
    {
        $categories = Category::all();

        return view('admin.facilities.edit', compact(
            'facility',
            'categories'
        ));
    }

    // Memperbarui fasilitas
    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'description' => 'nullable|string',
            'condition' => 'required|in:baik,rusak ringan,rusak berat',
        ]);

        $facility->update($validated);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui!');
    }

    // Menghapus fasilitas
    public function destroy(Facility $facility)
    {
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus!');
    }
}
