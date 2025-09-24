<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AnggotaController;
use App\Http\Controllers\Api\SimpananController;
use App\Http\Controllers\Api\PinjamanController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\NotifikasiController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 🔑 AUTHENTICATION
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
});

// 👥 ANGGOTA (Admin Only)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('anggota', AnggotaController::class);
});

// 💰 SIMPANAN
Route::middleware(['auth:sanctum'])->group(function () {
    // Admin → input simpanan anggota
    Route::post('/simpanan', [SimpananController::class, 'store']);
    Route::put('/simpanan/{id}', [SimpananController::class, 'update']);
    Route::delete('/simpanan/{id}', [SimpananController::class, 'destroy']);

    // Anggota → lihat riwayat simpanan pribadi
    Route::get('/simpanan/riwayat', [SimpananController::class, 'riwayat']);
});

// 💳 PINJAMAN
Route::middleware(['auth:sanctum'])->group(function () {
    // Anggota → ajukan pinjaman
    Route::post('/pinjaman/ajukan', [PinjamanController::class, 'ajukan']);
    Route::get('/pinjaman/saya', [PinjamanController::class, 'riwayatAnggota']);

    // Admin → persetujuan pinjaman & kelola angsuran
    Route::get('/pinjaman', [PinjamanController::class, 'index']); // list semua
    Route::put('/pinjaman/{id}/setujui', [PinjamanController::class, 'setujui']);
    Route::put('/pinjaman/{id}/tolak', [PinjamanController::class, 'tolak']);
    Route::post('/pinjaman/{id}/angsuran', [PinjamanController::class, 'angsuran']);
});

// 📊 LAPORAN (Admin Only)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/laporan/bulanan', [LaporanController::class, 'bulanan']);
    Route::get('/laporan/tahunan', [LaporanController::class, 'tahunan']);
});

// 🔔 NOTIFIKASI (Sistem + User lihat)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/notifikasi', [NotifikasiController::class, 'index']);
    Route::put('/notifikasi/{id}/baca', [NotifikasiController::class, 'tandaiDibaca']);
});
