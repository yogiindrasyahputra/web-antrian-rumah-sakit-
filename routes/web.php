<?php

use App\Http\Controllers\Admin\ClinicController as AdminClinicController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\StaffQueueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QueueController::class, 'index'])->name('home');
Route::get('/daftar', [QueueController::class, 'create'])->name('queue.create');
Route::post('/daftar', [QueueController::class, 'store'])->middleware('throttle:10,1')->name('queue.store');
Route::get('/tiket/{ticketCode}', [QueueController::class, 'ticket'])->name('queue.ticket');
Route::get('/status', [QueueController::class, 'statusForm'])->name('queue.status.form');
Route::post('/status', [QueueController::class, 'status'])->middleware('throttle:10,1')->name('queue.status');
Route::get('/layar-antrian', [QueueController::class, 'display'])->name('queue.display');
Route::get('/layar-antrian/data', [QueueController::class, 'displayUpdates'])->name('queue.display.updates');
Route::get('/poli', [QueueController::class, 'clinics'])->name('queue.clinics');
Route::get('/estimasi', [QueueController::class, 'estimates'])->name('queue.estimates');
Route::view('/panduan', 'help.guide')->name('queue.guide');
Route::view('/privasi', 'help.privacy')->name('queue.privacy');

Route::get('/petugas/masuk', [StaffAuthController::class, 'create'])->name('login');
Route::post('/petugas/masuk', [StaffAuthController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('login.store');
Route::get('/petugas/daftar-akun', [StaffAuthController::class, 'createRegistration'])->name('staff.register');
Route::post('/petugas/daftar-akun', [StaffAuthController::class, 'storeRegistration'])
    ->middleware('throttle:6,1')
    ->name('staff.register.store');

Route::middleware(['auth', 'role:staff,admin'])->prefix('petugas')->name('staff.')->group(function () {
    Route::get('/', [StaffQueueController::class, 'dashboard'])->name('dashboard');
    Route::get('/daftar-langsung', [StaffQueueController::class, 'showWalkIn'])->name('register-walk-in.form');
    Route::post('/daftar-langsung', [StaffQueueController::class, 'registerWalkIn'])->name('register-walk-in');
    Route::get('/pencarian', [StaffQueueController::class, 'search'])->name('search');
    Route::get('/laporan', [StaffQueueController::class, 'report'])->name('report');
    Route::post('/panggil-berikutnya', [StaffQueueController::class, 'callNext'])->name('call-next');
    Route::post('/antrian/{ticket}/panggil', [StaffQueueController::class, 'call'])->name('call');
    Route::post('/antrian/{ticket}/panggil-ulang', [StaffQueueController::class, 'recall'])->name('recall');
    Route::post('/antrian/{ticket}/lewati', [StaffQueueController::class, 'skip'])->name('skip');
    Route::post('/antrian/{ticket}/selesai', [StaffQueueController::class, 'complete'])->name('complete');
    Route::post('/keluar', [StaffAuthController::class, 'destroy'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/poli', [AdminClinicController::class, 'index'])->name('clinics.index');
    Route::post('/poli', [AdminClinicController::class, 'store'])->name('clinics.store');
    Route::put('/poli/{clinic}', [AdminClinicController::class, 'update'])->name('clinics.update');
    Route::patch('/poli/{clinic}/aktif', [AdminClinicController::class, 'toggle'])->name('clinics.toggle');
    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
    Route::patch('/pengguna/{user}/setujui', [AdminUserController::class, 'approve'])->name('users.approve');
});
