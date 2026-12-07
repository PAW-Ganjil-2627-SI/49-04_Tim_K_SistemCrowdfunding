<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramBantuanController;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\PenyalurController;

// ==========================================
// HOMEPAGE UTAMA
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ==========================================
// REGISTRASI DAN LOGIN
// ==========================================
Route::post('/register-user', [HomeController::class, 'registerUser'])
    ->name('register.user');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])
    ->name('auth.google');

Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])
    ->name('auth.google.callback');

Route::get('/login', function () {
    return redirect()->route('home', ['login' => 1]);
})->name('login');

// ==========================================
// PROGRAM BANTUAN
// ==========================================
Route::resource('programs', ProgramBantuanController::class);

// ==========================================
// PENDAFTARAN DONATUR - PUBLIK
// ==========================================
Route::get('/daftar-donatur', [DonaturController::class, 'createPublic'])
    ->name('donatur.public.create');

Route::post('/daftar-donatur', [DonaturController::class, 'storePublic'])
    ->middleware('throttle:5,1')
    ->name('donatur.public.store');

// ==========================================
// DAFTAR DONATUR - PUBLIK
// ==========================================
Route::get('/donatur', [DonaturController::class, 'index'])
    ->name('donatur.index');

// ==========================================
// FITUR USER / DONATUR
// ==========================================
Route::middleware(['auth', 'role:donatur'])->group(function () {

    Route::get('/donatur/dashboard', [DonaturController::class, 'dashboard'])
        ->name('donatur.dashboard');

    Route::get('/donatur/create', [DonaturController::class, 'create'])
        ->name('donatur.create');

    Route::post('/donatur', [DonaturController::class, 'store'])
        ->name('donatur.store');

    Route::get('/donatur/edit-own', [DonaturController::class, 'editOwn'])
        ->name('donatur.edit-own');

    Route::put('/donatur/update-own', [DonaturController::class, 'updateOwn'])
        ->name('donatur.update-own');

    Route::delete('/donatur/delete-own', [DonaturController::class, 'destroyOwn'])
        ->name('donatur.destroy-own');
});

// ==========================================
// FITUR ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Pengelolaan seluruh data Donatur
    Route::get('/admin/donatur/create', [DonaturController::class, 'createAdmin'])
        ->name('admin.donatur.create');

    Route::post('/admin/donatur', [DonaturController::class, 'storeAdmin'])
        ->name('admin.donatur.store');

    Route::get('/donatur/{donatur}/edit', [DonaturController::class, 'edit'])
        ->name('donatur.edit');

    Route::put('/donatur/{donatur}', [DonaturController::class, 'update'])
        ->name('donatur.update');

    Route::delete('/donatur/{donatur}', [DonaturController::class, 'destroy'])
        ->name('donatur.destroy');

    // Pengelolaan Lembaga
    Route::resource('penyalurs', PenyalurController::class)
        ->except(['index', 'show']);
});

// ==========================================
// BANK & REKENING - PUBLIK
// ==========================================
Route::get('/rekening', [RekeningController::class, 'index'])
    ->name('rekening.index');

// ==========================================
// BANK & REKENING - USER / DONATUR DAN ADMIN
// ==========================================
Route::middleware(['auth', 'role:donatur,admin'])->group(function () {

    Route::post('/rekening', [RekeningController::class, 'store'])
        ->name('rekening.store');

    Route::put('/rekening/{rekening}', [RekeningController::class, 'update'])
        ->name('rekening.update');

    Route::delete('/rekening/{rekening}', [RekeningController::class, 'destroy'])
        ->name('rekening.destroy');
});

// ==========================================
// LEMBAGA - PUBLIK
// ==========================================
Route::resource('penyalurs', PenyalurController::class)
    ->only(['index', 'show']);