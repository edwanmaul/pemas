<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ReportController as UserReportController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', fn() => view('welcome'));

Route::middleware(['auth','verified'])->get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
})->name('dashboard');

Route::prefix('user')->name('user.')->middleware(['auth','role:masyarakat'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // BUAT LAPORAN
    Route::get('/reports/create', [UserReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [UserReportController::class, 'store'])->name('reports.store');

    // ⬇⬇⬇ ROUTE BARU: LAPORAN SAYA (LIST)
    Route::get('/reports', [UserReportController::class, 'index'])->name('reports.index');

    // DETAIL LAPORAN
    Route::get('/reports/{report}', [UserReportController::class, 'show'])->name('reports.show');

    // RINGKASAN
    Route::get('/ringkasan', [UserDashboardController::class, 'summary'])->name('summary');
});

Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
    Route::post('/reports/{report}/respond', [AdminReportController::class, 'respond'])->name('reports.respond');
    Route::patch('/reports/{report}/status', [AdminReportController::class, 'updateStatus'])->name('reports.updateStatus');

    // 🔥 PERBAIKAN DI SINI
    Route::get('/laporan-terbaru', [AdminDashboardController::class, 'laporanTerbaru'])
        ->name('laporan-terbaru');
});

require __DIR__.'/auth.php';