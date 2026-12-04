<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;

class DashboardController extends Controller
{

public function index()
{
    $total = Complaint::count();

    $waiting = Complaint::where('status', 'menunggu')->count();

    $processing = Complaint::where('status', 'diproses')->count();

    $completed = Complaint::where('status', 'selesai')->count();

    $latestComplaints = Complaint::with([
        'user',
        'facility'
    ])->latest()->take(5)->get();

    // Statistik pengaduan per bulan
    $monthlyData = Complaint::selectRaw(
        'MONTH(created_at) as month, COUNT(*) as total'
    )
        ->whereYear('created_at', now()->year)
        ->groupByRaw('MONTH(created_at)')
        ->pluck('total', 'month');

    $monthlyComplaints = [];

    for ($month = 1; $month <= 12; $month++) {
        $monthlyComplaints[] = $monthlyData[$month] ?? 0;
    }

    return view('admin.dashboard', compact(
        'total',
        'waiting',
        'processing',
        'completed',
        'latestComplaints',
        'monthlyComplaints'
    ));
}

}
