<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\PengingatController;
use App\Http\Controllers\HistoriController;
use App\Http\Controllers\PengaturanController;
use Illuminate\Support\Facades\Route;;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
// landing page
Route::get('/index', [IndexController::class, 'index'])->name('index');
// Auth Routes - Guest only (tidak bisa diakses kalau sudah login)
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login'])->name('login.post');

    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard & halaman dalam app - harus login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard',   [DashboardController::class, 'index'])->name('dashboard');

    // Placeholder untuk halaman lain (akan diisi setelah halaman dikirim)
    Route::get('/catatan', [CatatanController::class, 'index'])->name('catatan');
        Route::get('/pengingat', [PengingatController::class, 'index'])->name('pengingat');
    Route::get('/histori', [HistoriController::class, 'index'])->name('histori');
       Route::get('/pengaturan',    [PengaturanController::class, 'index'])->name('pengaturan');
Route::put('/pengaturan',    [PengaturanController::class, 'update'])->name('pengaturan.update');
Route::delete('/pengaturan', [PengaturanController::class, 'destroy'])->name('pengaturan.destroy');
});
