<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CetakRaporController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cetak-rapor/{id}', [CetakRaporController::class, 'cetak'])
    ->name('cetak.rapor');