<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/tracks');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'admin.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('admin/tracks', TrackController::class)->except('show');
});
