<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;

// Rute Autentikasi (Guest - Hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Frontend (WAJIB LOGIN - Bisa diakses User biasa & Admin)
Route::middleware('auth')->group(function () {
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

    Route::get('/berita', [BeritaController::class, 'index']);
    Route::get('/berita/{slug}', [BeritaController::class, 'show']);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Data Mahasiswa (CRUD) - Hanya bisa diakses ADMIN
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/datamahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/datamahasiswa/tambahdata', [MahasiswaController::class, 'create']);
    Route::post('/datamahasiswa', [MahasiswaController::class, 'store']);
    Route::get('/datamahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit']);
    Route::put('/datamahasiswa/{mahasiswa}', [MahasiswaController::class, 'update']);
    Route::delete('/datamahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy']);
});