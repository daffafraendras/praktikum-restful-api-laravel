<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanenController; // Import Controller

Route::get('/data-panen/tambah', [PanenController::class, 'create'])->name('panen.create');

Route::post('/data-panen/simpan', [PanenController::class, 'store'])->name('panen.store');

Route::get('/data-panen', [PanenController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});
