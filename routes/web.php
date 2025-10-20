<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Public
|--------------------------------------------------------------------------
| Rute yang dapat diakses oleh semua orang (termasuk yang belum login).
*/

// Halaman Beranda (Home Page)
Route::get('/', function () {
    // Anda bisa mengarahkan ke view 'welcome' atau view 'home'
    return view('welcome'); 
})->name('home');

// Login Routes (Tetap public)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Routes Terotentikasi (Admin & User)
|--------------------------------------------------------------------------
| Rute-rute di bawah ini hanya bisa diakses setelah user berhasil login.
*/
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard User (Default jika role-nya 'user')
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
});

/*
|--------------------------------------------------------------------------
| Routes Khusus Admin
|--------------------------------------------------------------------------
*/
// Middleware untuk memastikan hanya Admin yang bisa mengakses
Route::middleware(['auth', 'can:access-admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});