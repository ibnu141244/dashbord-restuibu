<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/display-antrean', 'display-antrean')->name('display-antrean');

Route::view('/antrianpoli', 'antrianpoli')->name('antrianpoli');
