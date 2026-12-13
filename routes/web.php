<?php

use App\Http\Controllers\PaketController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung menampilkan form Pemilih Paket Data Termurah.
Route::get('/', [PaketController::class, 'index'])->name('paket.index');

// Memproses pilihan paket yang dikirim dari form.
Route::post('/pilih', [PaketController::class, 'pilih'])->name('paket.pilih');
