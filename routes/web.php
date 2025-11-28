<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftarController;

Route::get('/', function () {
    return redirect()->route('pendaftar.index');
});

Route::get('/pendaftar', [PendaftarController::class, 'index'])->name('pendaftar.index');
Route::get('/pendaftar/create', [PendaftarController::class, 'create'])->name('pendaftar.create');
Route::post('/pendaftar', [PendaftarController::class, 'store'])->name('pendaftar.store');
Route::get('/pendaftar/{id}/edit', [PendaftarController::class, 'edit'])->name('pendaftar.edit');
Route::put('/pendaftar/{id}', [PendaftarController::class, 'update'])->name('pendaftar.update');
Route::delete('/pendaftar/{id}', [PendaftarController::class, 'destroy'])->name('pendaftar.destroy');
Route::get('pendaftar/export/excel', [PendaftarController::class, 'exportExcel'])->name('pendaftar.export.excel');
Route::get('pendaftar/export/pdf', [PendaftarController::class, 'exportPdf'])->name('pendaftar.export.pdf');
Route::resource('pendaftar', PendaftarController::class);