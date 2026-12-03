<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KucingController;
use App\Http\Controllers\PemilikController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(Auth::check() ? 'home' : 'login');
});

Auth::routes(['register' => false]);

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::resource('pemilik', PemilikController::class)->except(['show', 'destroy']);

    Route::delete('pemilik/{pemilik}', [PemilikController::class, 'destroy'])
        ->name('pemilik.destroy')
        ->middleware('can:admin');

    Route::resource('kucing', KucingController::class)->except(['show', 'destroy']);

    Route::delete('kucing/{kucing}', [KucingController::class, 'destroy'])
        ->name('kucing.destroy')
        ->middleware('can:admin');
});
