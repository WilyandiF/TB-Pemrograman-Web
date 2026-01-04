<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonasiController;

Route::get('/', [DonasiController::class, 'index'])->name('home');
Route::get('/admin/login', [DonasiController::class, 'showLogin'])->name('login.form');
Route::post('/admin/login', [DonasiController::class, 'processLogin'])->name('admin.process');
Route::get('/admin/logout', [DonasiController::class, 'logout'])->name('admin.logout');
Route::get('/kelola-rahasia', [DonasiController::class, 'admin'])->name('admin.home');

Route::resource('donasi', DonasiController::class)->except(['index']);
Route::post('/donasi/{id}/bayar', [DonasiController::class, 'donasiNow'])->name('donasi.bayar');
