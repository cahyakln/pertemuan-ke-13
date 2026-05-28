<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// halaman user
Route::get('/beranda', function () {
    return view('user.beranda');
});

Route::get('/tentang', function () {
    return view('user.tentang');
});

Route::get('/fitur', function () {
    return view('user.fitur');
});

Route::get('/harga', function () {
    return view('user.harga');
});

Route::get('/blog', function () {
    return view('user.blog');
});

// Autentikasi bawaan Laravel UI (hanya sekali)
Auth::routes();

// Route home (hanya sekali)
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Rute Group untuk Admin (Hanya boleh diakses oleh user yang sudah Login)
Route::middleware(['auth'])->group(function () {

    // Halaman Utama Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // CRUD Pengguna, Kategori & Berita
    Route::resource('/admin/users', UserController::class);
    Route::resource('/admin/categories', CategoryController::class);
    Route::resource('/admin/articles', ArticleController::class);

});
