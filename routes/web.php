<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

// ================= UNIVERSAL DASHBOARD REDIRECT =================
Route::middleware('auth')->get('/dashboard', function () {
    if (!session('auth')) {
        return redirect()->route('login');
    }

    $user = session('user');
    $role = $user->role;

    if ($role === 'superadmin') {
        return redirect()->route('superadmin.dashboard');
    } elseif ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('user.dashboard');
    }
})->name('dashboard');

// ================= PROFILE (ALL ROLES) =================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ================= ROLE BASED ROUTES =================

// USER
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/', [DashboardController::class, 'user'])->name('dashboard');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('reports/{id}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('reports/{id}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::put('reports/{id}', [ReportController::class, 'update'])->name('reports.update');
    Route::delete('reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::get('/reports/{id}/export-word', [ReportController::class, 'exportWord'])->name('reports.exportWord');

});

// ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');

    // CRUD terbatas untuk laporan
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('reports/{id}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('reports/{id}/export', [ExportController::class, 'exportWord'])->name('reports.export');

    // Tambahkan baris ini 
    Route::delete('reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');


    // Verifikasi & Export
    Route::put('reports/{id}/verify', [ReportController::class, 'verify'])->name('reports.verify');
    Route::get('reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
});

// SUPERADMIN
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/', [DashboardController::class, 'superadmin'])->name('dashboard');

    // Manajemen User
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset');

    // Full CRUD laporan
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('reports/{id}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('reports/{id}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::put('reports/{id}', [ReportController::class, 'update'])->name('reports.update');
    Route::delete('reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::get('reports/{id}/export', [ExportController::class, 'exportWord'])->name('reports.export');

    // Verifikasi & Export
    Route::put('reports/{id}/verify', [ReportController::class, 'verify'])->name('reports.verify');
    Route::put('reports/{id}/reject', [ReportController::class, 'reject'])->name('reports.reject');
    Route::get('reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');

    // Endpoint reset demo agar laporan benar-benar kosong
    Route::post('/reports/reset', [ReportController::class, 'resetDemo'])->name('reports.reset');
});

// Route khusus untuk hapus semua laporan (tanpa middleware untuk menghindari konflik)
Route::post('/superadmin/reports/delete-all', [ReportController::class, 'deleteAll'])->name('superadmin.reports.deleteAll');

// =====================================================

// Auth routes
require __DIR__.'/auth.php';

// Disable register route
Route::get('/register', fn() => abort(404));
Route::post('/register', fn() => abort(404));

// Route untuk menayangkan file storage/public agar link lampiran aman
Route::get('/files/{path}', [FileController::class, 'show'])->where('path', '.*')->name('files.show');