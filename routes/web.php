<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/display-antrean', 'display-antrean')->name('display-antrean');

Route::view('/antrianpoli', 'antrianpoli')->name('antrianpoli');

Route::get('/jadwaloperasi', [DashboardController::class, 'jadwal_operasi'])->name('jadwaloperasi');
