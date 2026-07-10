<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/karyawan/import', [\App\Http\Controllers\KaryawanController::class, 'import'])->name('karyawan.import');
    Route::get('/karyawan/download-template', [\App\Http\Controllers\KaryawanController::class, 'downloadTemplate'])->name('karyawan.download-template');
    Route::resource('karyawan', \App\Http\Controllers\KaryawanController::class);
    Route::put('/karyawan/{karyawan}/toggle-status', [\App\Http\Controllers\KaryawanController::class, 'toggleStatus'])->name('karyawan.toggle-status');
    Route::resource('kantor', \App\Http\Controllers\KantorController::class);
    Route::get('/absensi', [\App\Http\Controllers\Admin\AbsensiController::class, 'index'])->name('admin.absensi');
    Route::get('/absensi/export', [\App\Http\Controllers\Admin\AbsensiController::class, 'export'])->name('admin.absensi.export');
    Route::get('/izin', [\App\Http\Controllers\Admin\IzinController::class, 'index'])->name('admin.izin.index');
    Route::put('/izin/{izin}', [\App\Http\Controllers\Admin\IzinController::class, 'updateStatus'])->name('admin.izin.update');
    Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('admin.laporan.index');
});

Route::middleware(['auth', 'karyawan'])->prefix('karyawan')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\KaryawanDashboardController::class, 'index'])->name('karyawan.dashboard');
    Route::get('/absen', [\App\Http\Controllers\AbsensiController::class, 'create'])->name('absen.create');
    Route::post('/absen', [\App\Http\Controllers\AbsensiController::class, 'store'])->name('absen.store');
    Route::get('/izin', [\App\Http\Controllers\KaryawanIzinController::class, 'index'])->name('karyawan.izin');
    Route::post('/izin', [\App\Http\Controllers\KaryawanIzinController::class, 'store'])->name('karyawan.izin.store');
    Route::get('/register-face', [\App\Http\Controllers\KaryawanDashboardController::class, 'showRegisterFace'])->name('karyawan.register-face');
    Route::post('/store-face', [\App\Http\Controllers\KaryawanDashboardController::class, 'storeFace'])->name('karyawan.store-face');

    // Profil & Password
    Route::get('/profile', [\App\Http\Controllers\KaryawanProfileController::class, 'editProfile'])->name('karyawan.profile');
    Route::put('/profile', [\App\Http\Controllers\KaryawanProfileController::class, 'updateProfile'])->name('karyawan.profile.update');
    Route::get('/password', [\App\Http\Controllers\KaryawanProfileController::class, 'editPassword'])->name('karyawan.password');
    Route::put('/password', [\App\Http\Controllers\KaryawanProfileController::class, 'updatePassword'])->name('karyawan.password.update');
});
