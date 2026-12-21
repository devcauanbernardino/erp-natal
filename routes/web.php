<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CriancaController;
use App\Http\Controllers\CartaController;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/dashboard');

Route::get('/login', [App\Http\Controllers\AuthController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');
Route::resource('criancas', CriancaController::class)->middleware(['auth', 'perfil:noel,mamae_noel']);
Route::resource('cartas', CartaController::class)->middleware(['auth', 'perfil:noel,mamae_noel']);