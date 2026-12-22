<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PermintaanController;
use App\Models\Permintaan;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/permintaan')->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::controller(PermintaanController::class)->prefix('permintaan')->name('permintaan.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->can('create', Permintaan::class)->name('store');
        Route::get('/{permintaan}', 'show')->can('view', 'permintaan')->name('show');
        Route::patch('/{permintaan}/putusan', 'putuskan')->can('putuskan', 'permintaan')->name('putusan');
        Route::delete('/{permintaan}', 'destroy')->can('delete', 'permintaan')->name('destroy');
    });
});
