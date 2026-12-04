<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    // Menampilkan daftar pengaduan milik siswa
    public function index()
    {
        $complaints = Complaint::with('facility')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('student.complaints.index', compact('complaints'));
    }

    // Menampilkan formulir pengaduan
    public function create()
    {
        $facilities = Facility::orderBy('name')->get();

        return view('student.complaints.create', compact('facilities'));
    }

    // Menyimpan pengaduan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'facility_id' => 'required|exists:facilities,id',
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'severity' => 'required|in:ringan,sedang,berat',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'facility_id.required' => 'Silakan pilih fasilitas.',
            'facility_id.exists' => 'Fasilitas yang dipilih tidak valid.',
            'title.required' => 'Judul pengaduan wajib diisi.',
            'description.required' => 'Deskripsi kerusakan wajib diisi.',
            'severity.required' => 'Silakan pilih tingkat kerusakan.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Upload foto jika siswa menyertakannya
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('complaints', 'public');
        }

        // Identitas siswa diambil dari akun yang sedang login
        $validated['user_id'] = Auth::id();

        // Status awal otomatis menunggu
        $validated['status'] = 'menunggu';

        $complaint = Complaint::create($validated);

        \App\Models\ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'old_status' => null,
            'new_status' => 'menunggu',
            'note' => 'Pengaduan berhasil dikirim oleh siswa.',
        ]);

        return redirect()
            ->route('siswa.complaints.index')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }


    // Menampilkan detail dan riwayat pengaduan siswa
    public function show($id)
    {
        $complaint = Complaint::with([
            'facility',
            'histories.user'
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('student.complaints.show', compact('complaint'));
    }
}
