<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

// Route bawaan Laravel (biarkan saja)
Route::get('/', function () {
    return view('welcome');
});

// Route MVC untuk praktikum ini
Route::get('/buku', [BukuController::class, 'index']);
Route::get('/buku/{kode}', [BukuController::class, 'show']);