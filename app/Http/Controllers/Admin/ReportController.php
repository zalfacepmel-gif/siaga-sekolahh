<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter tanggal
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Query dasar pengaduan
        $query = Complaint::with(['user', 'facility']);

        // Filter tanggal awal
        if (!empty($validated['start_date'])) {
            $query->whereDate('created_at', '>=', $validated['start_date']);
        }

        // Filter tanggal akhir
        if (!empty($validated['end_date'])) {
            $query->whereDate('created_at', '<=', $validated['end_date']);
        }

        // Data pengaduan sesuai filter
        $complaints = (clone $query)
            ->latest()
            ->get();

        // Statistik berdasarkan filter
        $total = $complaints->count();

        $waiting = $complaints->where('status', 'menunggu')->count();

        $verified = $complaints->where('status', 'diverifikasi')->count();

        $processing = $complaints->where('status', 'diproses')->count();

        $completed = $complaints->where('status', 'selesai')->count();

        $rejected = $complaints->where('status', 'ditolak')->count();

        return view('admin.reports.index', compact(
            'complaints',
            'total',
            'waiting',
            'verified',
            'processing',
            'completed',
            'rejected'
        ));
    }
}
