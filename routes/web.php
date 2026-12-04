
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\ComplaintController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Redirect berdasarkan role pengguna
Route::get('/dashboard', function () {
    $user = request()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    }

    abort(403);
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Dashboard dan fitur khusus Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD Data Fasilitas
        Route::resource('facilities', FacilityController::class)
            ->except(['show']);

        // CRUD Data Kategori
        Route::resource('categories', CategoryController::class);

        // Data Pengguna
     Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);


        // Data Pengaduan
        Route::resource('complaints', AdminComplaintController::class)
            ->only(['index', 'show', 'update']);

        // Laporan Pengaduan
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
    });

Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        Route::get('/dashboard', [StudentDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('complaints', ComplaintController::class)
            ->only(['index', 'create', 'store']);

        Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])
            ->name('complaints.show');
    });

require __DIR__ . '/auth.php';
