<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KosController::class, 'index'])->name('kos.index');
Route::get('/kos/{kos:slug}', [KosController::class, 'show'])->name('kos.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('kelola')->name('kos.')->group(function () {
    Route::get('/', [KosController::class, 'manage'])->name('manage');
    Route::get('/tambah', [KosController::class, 'create'])->name('create');
    Route::post('/', [KosController::class, 'store'])->name('store');
    Route::get('/{kos}/edit', [KosController::class, 'edit'])->name('edit');
    Route::put('/{kos}', [KosController::class, 'update'])->name('update');
    Route::delete('/{kos}', [KosController::class, 'destroy'])->name('destroy');
});
