<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Halaman depan - redirect ke dashboard jika sudah login, atau ke login jika belum
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Dashboard setelah login
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Group routes yang butuh login
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ✅ Laporan Harian (Semua role bisa akses)
    Route::resource('/laporan', LaporanController::class)->except(['edit', 'update']);
    
    // 📁 Download file laporan
    Route::get('/laporan/{id}/download', [LaporanController::class, 'download'])->name('laporan.download');
    
    // 📊 Export laporan
    Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export-excel');

    // 🔍 Pencarian laporan
    Route::get('/laporan/search', [LaporanController::class, 'search'])->name('laporan.search');

    // 👨‍🏫 Fitur Dosen - Melihat semua laporan mahasiswa (Admin dan Dosen)
    Route::get('/dosen/laporan', [LaporanController::class, 'fiturDosen'])->name('laporan.fitur-dosen')
        ->middleware('role:admin,dosen');

    // ✅ Approval System (Admin dan Dosen)
    Route::get('/approval/{id}', [App\Http\Controllers\ApprovalController::class, 'showApproval'])->name('approval.show')
        ->middleware('role:admin,dosen');
    Route::post('/approval/{id}/approve', [App\Http\Controllers\ApprovalController::class, 'approve'])->name('approval.approve')
        ->middleware('role:admin,dosen');
    Route::post('/approval/{id}/reject', [App\Http\Controllers\ApprovalController::class, 'reject'])->name('approval.reject')
        ->middleware('role:admin,dosen');
    Route::post('/approval/{id}/reset', [App\Http\Controllers\ApprovalController::class, 'reset'])->name('approval.reset')
        ->middleware('role:admin,dosen');

    // 👤 User Management (Admin only)
    Route::resource('/users', UserController::class)->middleware('role:admin');

    // 📊 Analytics (Admin only)
    Route::get('/analytics', [App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics.index')
        ->middleware('role:admin');
});

require __DIR__.'/auth.php';