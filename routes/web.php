<?php

use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'welcome'])->name('welcome');
Route::post('/store', [WelcomeController::class, 'store'])->name('welcome.store');
Route::get('/berhasil', [WelcomeController::class, 'berhasil'])->name('berhasil');
Route::resource('buku', \App\Http\Controllers\BukuController::class);
Route::view('/kontak', 'kontak');
