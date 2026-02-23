<?php

use Illuminate\Support\Facades\Route;


// --- LANGKAH PENTING --- 
// Import Controller yang baru saja dibuat use App\Http\Controllers\InfoController;  
use App\Http\Controllers\InfoController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Models\Produk;

// Menghubungkan URL ke Controller 
Route::get('/halo', [InfoController::class, 'halo']);

// Menghubungkan URL ke method
Route::get('/kampus', [InfoController::class, 'kampus']);
Route::get('/ikmi', [InfoController::class, 'ikmi']);
Route::get('/dosen', [InfoController::class, 'dosen']);
Route::get('/mahasiswa/{nama}/{nim}', [InfoController::class, 'detailMahasiswa']);

//PRAKTIKUM
Route::resource('produk', ProdukController::class);
Route::resource('kategori', KategoriController::class);

//QUIZ
Route::resource('koleksi', BukuController::class);