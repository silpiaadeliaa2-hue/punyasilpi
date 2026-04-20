<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;

// Membuat halaman utama (localhost:8000) langsung menampilkan data anggota
Route::get('/', [AnggotaController::class, 'index']);

// Membuat semua route CRUD (index, create, store, edit, update, destroy) otomatis
Route::resource('anggota', AnggotaController::class);
