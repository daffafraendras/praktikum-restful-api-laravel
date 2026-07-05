<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HarvestController;

// Route Publik untuk Autentikasi
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route yang Diproteksi (Harus Login / Bawa Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('harvests', HarvestController::class);
});