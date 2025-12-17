<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // PRODUK
    Route::post('/produk/create',        [ProdukController::class, 'create']);
    Route::get('/produk/read',           [ProdukController::class, 'read']);
    Route::post('/produk/update/{id}',   [ProdukController::class, 'update']);   // <-- pakai {id}
    Route::delete('/produk/delete/{id}', [ProdukController::class, 'delete']);   // <-- pakai {id}

    // KATEGORI
    Route::post('/kategori/create',        [KategoriController::class, 'create']);
    Route::get('/kategori/read',           [KategoriController::class, 'read']);
    Route::post('/kategori/update/{id}',   [KategoriController::class, 'update']);
    Route::delete('/kategori/delete/{id}', [KategoriController::class, 'delete']);

    // PELANGGAN
    Route::post('/pelanggan/create',        [PelangganController::class, 'create']);
    Route::get('/pelanggan/read',           [PelangganController::class, 'read']);
    Route::post('/pelanggan/update/{id}',   [PelangganController::class, 'update']);
    Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'delete']);
});
