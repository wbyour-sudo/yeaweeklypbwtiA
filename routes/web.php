<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('home', [
        'title' => 'home',
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Profile',
        'name' => 'Yanuar Eka Arifiyanto',
        'nim' => '13242520002',
        'prodi' => 'Teknologi Informasi',
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        'title' => 'Contact',
    ]);
});

// Pastikan rute berita ini aktif dan memanggil BeritaController
Route::get('/berita', [BeritaController::class, 'index']);
Route::get('/berita/{slug}', [BeritaController::class, 'show']);

// Data Mahasiswa (CRUD)
Route::get('/datamahasiswa', [MahasiswaController::class, 'index']);
Route::get('/datamahasiswa/tambahdata', [MahasiswaController::class, 'create']);
Route::post('/datamahasiswa', [MahasiswaController::class, 'store']);
Route::get('/datamahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit']);
Route::put('/datamahasiswa/{mahasiswa}', [MahasiswaController::class, 'update']);
Route::delete('/datamahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy']);