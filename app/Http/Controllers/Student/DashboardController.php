<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Mengambil 5 pengaduan terbaru milik siswa
        $complaints = Complaint::with('facility')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Menghitung jumlah pengaduan
        $total = Complaint::where('user_id', $user->id)->count();

        $waiting = Complaint::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->count();

        $processing = Complaint::where('user_id', $user->id)
            ->where('status', 'diproses')
            ->count();

        $completed = Complaint::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        return view('student.dashboard', compact(
            'complaints',
            'total',
            'waiting',
            'processing',
            'completed'
        ));
    }
}
