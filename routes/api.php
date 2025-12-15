<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IncidentController;

// AUTH
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// ROUTE YANG BUTUH LOGIN
Route::middleware('auth:sanctum')->group(function () {

    // info user & logout
    Route::get('/me',     [AuthController::class, 'me']);
    Route::post('/logout',[AuthController::class, 'logout']);

    // === Mahasiswa: kirim laporan insiden ===
    // pastikan RoleMiddleware sudah dibuat, kalau belum bisa hapus 'role:mahasiswa' dulu
    Route::middleware('role:mahasiswa')->group(function () {
        Route::post('/incidents', [IncidentController::class, 'store']);
    });
});
