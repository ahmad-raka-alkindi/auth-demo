<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

// Halaman Utama awal Laravel
Route::get('/', function () {
    return view('welcome');
});

// Halaman Dashboard untuk User Biasa (Hanya yang sudah login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ======================== RUTE KHUSUS ADMIN ========================
// Hanya bisa diakses oleh user yang login DAN memiliki role 'admin'
Route::get('/admin/dashboard', function () {
    return view('admin_dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');
// ====================================================================

// Fitur Pengaturan Profil (Bawaan Breeze yang sudah mendukung No. HP)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';