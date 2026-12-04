<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    // Menampilkan semua pengaduan
    public function index()
    {
        $complaints = Complaint::with(['user', 'facility'])
            ->latest()
            ->get();

        return view('admin.complaints.index', compact('complaints'));
    }

    // Menampilkan detail pengaduan
    public function show(Complaint $complaint)
    {
        $complaint->load([
            'user',
            'facility',
            'histories.user'
        ]);

        return view('admin.complaints.show', compact('complaint'));
    }

    // Memperbarui status dan catatan pengaduan
    public function update(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,diverifikasi,diproses,selesai,ditolak',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($complaint, $validated) {

            // Simpan data lama
            $oldStatus = $complaint->status;
            $oldNote = $complaint->admin_note;

            // Data baru
            $newStatus = $validated['status'];
            $newNote = $validated['admin_note'] ?? null;

            // Periksa perubahan
            $statusChanged = $oldStatus !== $newStatus;
            $noteChanged = $oldNote !== $newNote;

            // Perbarui pengaduan
            $complaint->update([
                'status' => $newStatus,
                'admin_note' => $newNote,
            ]);

            // Catat riwayat jika status atau catatan berubah
            if ($statusChanged || $noteChanged) {
                ComplaintHistory::create([
                    'complaint_id' => $complaint->id,
                    'user_id' => auth()->id(),
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'note' => $newNote,
                ]);
            }
        });

        return redirect()
            ->route('admin.complaints.show', $complaint->id)
            ->with('success', 'Pengaduan berhasil diperbarui!');
    }

    // Nonaktifkan create
    public function create()
    {
        abort(404);
    }

    // Nonaktifkan store
    public function store(Request $request)
    {
        abort(404);
    }

    // Nonaktifkan edit
    public function edit(Complaint $complaint)
    {
        abort(404);
    }

    // Nonaktifkan delete
    public function destroy(Complaint $complaint)
    {
        abort(404);
    }
}
