<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestbookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GuestbookController::class, 'index'])->name('guestbook.index');
Route::post('/kunjungan', [GuestbookController::class, 'store'])->name('guestbook.store');

Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.store');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/kunjungan', [AdminController::class, 'visits'])->name('visits.index');
    Route::get('/kunjungan/tambah', [AdminController::class, 'createVisit'])->name('visits.create');
    Route::post('/kunjungan', [AdminController::class, 'storeVisit'])->name('visits.store');
    Route::get('/kunjungan/{visit}', [AdminController::class, 'showVisit'])->name('visits.show');
    Route::get('/kunjungan/{visit}/edit', [AdminController::class, 'editVisit'])->name('visits.edit');
    Route::put('/kunjungan/{visit}', [AdminController::class, 'updateVisit'])->name('visits.update');
    Route::delete('/kunjungan/{visit}', [AdminController::class, 'deleteVisit'])->name('visits.destroy');
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports');
    Route::get('/laporan/csv', [AdminController::class, 'export'])->name('reports.export');
});
