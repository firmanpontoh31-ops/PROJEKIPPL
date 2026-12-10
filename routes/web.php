<?php

use App\Http\Controllers\PengeluaranController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aplikasi Tugas 1 hanya memiliki satu fitur utama: pencatatan
| pengeluaran. Halaman utama langsung dapat dibuka tanpa login.
|
*/

Route::get('/', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
