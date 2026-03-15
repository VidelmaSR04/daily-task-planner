<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\PengingatController;
use App\Http\Controllers\HistoriController;
use App\Http\Controllers\PengaturanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Landing page
Route::get('/index', [IndexController::class, 'index'])->name('index');

// Auth Routes - Guest only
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
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Task Routes
    Route::post('/tasks',          [DashboardController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}',  [DashboardController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}', [DashboardController::class, 'destroy'])->name('tasks.destroy');

    // Catatan
    Route::get('/catatan',            [CatatanController::class, 'index'])->name('catatan');
    Route::post('/catatan',           [CatatanController::class, 'store'])->name('catatan.store');
    Route::patch('/catatan/{catatan}', [CatatanController::class, 'togglePin'])->name('catatan.pin');
    Route::delete('/catatan/{catatan}',[CatatanController::class, 'destroy'])->name('catatan.destroy');

    // Pengingat
    Route::get('/pengingat',              [PengingatController::class, 'index'])->name('pengingat');
    Route::patch('/pengingat/{task}',     [PengingatController::class, 'toggle'])->name('pengingat.toggle');
    Route::delete('/pengingat/{task}',    [PengingatController::class, 'destroy'])->name('pengingat.destroy');

    // Histori
    Route::get('/histori', [HistoriController::class, 'index'])->name('histori');

    // Pengaturan
    Route::get('/pengaturan',    [PengaturanController::class, 'index'])->name('pengaturan');
    Route::put('/pengaturan',    [PengaturanController::class, 'update'])->name('pengaturan.update');
    Route::delete('/pengaturan', [PengaturanController::class, 'destroy'])->name('pengaturan.destroy');
});
