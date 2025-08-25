<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\KombinasiJadwalController; // pastikan sudah import controller ini
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardUserController::class, 'index'])->name('landingpage.dashboard');
Route::get('/download', [ScheduleController::class, 'downloadUser'])
     ->name('landingpage.unduh');


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route Profile (Bisa diakses oleh semua user)
Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::resource('profile', ProfileController::class)->except(['show']);
    Route::resource('dosen', DosenController::class);
    Route::resource('matakuliah', MatakuliahController::class);
    Route::resource('ruangan', RuanganController::class);
});

// Route Operator (Hanya untuk Operator)
Route::middleware(['auth', 'role:operator'])->group(function () {
    Route::resource('dosen', DosenController::class);
    Route::resource('matakuliah', MatakuliahController::class);
    Route::resource('ruangan', RuanganController::class);
    Route::resource('kombinasi', KombinasiJadwalController::class);
    Route::resource('schedule', ScheduleController::class);
    Route::get(
        '/schedule/{schedule}/pdf',
        [ScheduleController::class, 'pdf']
        )->name('schedule.pdf');
    Route::put(
            'kombinasi/{id}/updateheader',
            [KombinasiJadwalController::class, 'updateHeader']
        )->name('kombinasi.updateheader');
    Route::get('schedule/{schedule}/excel',
            [ScheduleController::class,'exportExcel'])
        ->name('schedule.excel');
    Route::get ('/admin/jadwal/upload',  [ScheduleController::class, 'showUploadForm'])
         ->name('admin.jadwal.upload.form');
    Route::post('/admin/jadwal/upload',  [ScheduleController::class, 'processUpload'])
         ->name('admin.jadwal.upload.process');


});

require __DIR__.'/auth.php';
