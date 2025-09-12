<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// Route Dashboard universal (redirect sesuai role)
Route::middleware('auth')->get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $role = Auth::user()->role;

    if ($role === 'superadmin') {
        return redirect()->route('superadmin.dashboard');
    } elseif ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('user.dashboard');
    }
})->name('dashboard');

// Profil User (semua role bisa akses jika login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========== ROUTE ROLE ===========

// hanya user
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user', function () {
        return view('user');
    })->name('user.dashboard');

    // reports untuk user
    Route::resource('reports', ReportController::class);
});

// hanya admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin');
    })->name('admin.dashboard');

    Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::post('/admin/reports/{report}/verify', [ReportController::class, 'verify'])->name('admin.reports.verify');
});

// hanya superadmin
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin', function () {
        return view('superadmin');
    })->name('superadmin.dashboard');

    Route::get('/superadmin/reports', [ReportController::class, 'allReports'])->name('superadmin.reports.index');
});

// ==================================

require __DIR__.'/auth.php';

// Disable register route
Route::get('/register', function () {
    abort(404);
});
