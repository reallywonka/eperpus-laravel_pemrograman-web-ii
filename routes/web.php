<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpusLaporanController;

Route::get('/', function () {
    return redirect('/perpus/laporan');
});

Route::prefix('perpus/laporan')->group(function () {
    Route::get('/', [PerpusLaporanController::class, 'index']);
    Route::post('/tambah', [PerpusLaporanController::class, 'store']);
    Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
});