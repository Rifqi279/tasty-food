<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BeritaController;
use App\Http\Controllers\Api\GaleriController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\ProfilPerusahaanController;
use App\Http\Controllers\Api\PesanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/berita', [BeritaController::class, 'index']);
    Route::get('/berita/{berita}', [BeritaController::class, 'show']);
    Route::post('/berita', [BeritaController::class, 'store']);
    Route::put('/berita/{berita}', [BeritaController::class, 'update']);
    Route::delete('/berita/{berita}', [BeritaController::class, 'destroy']);

    Route::get('/galeri', [GaleriController::class, 'index']);
    Route::get('/galeri/{galeri}', [GaleriController::class, 'show']);
    Route::post('/galeri', [GaleriController::class, 'store']);
    Route::put('/galeri/{galeri}', [GaleriController::class, 'update']);
    Route::delete('/galeri/{galeri}', [GaleriController::class, 'destroy']);

    Route::get('/menu', [MenuController::class, 'index']);
    Route::get('/menu/{menu}', [MenuController::class, 'show']);
    Route::post('/menu', [MenuController::class, 'store']);
    Route::put('/menu/{menu}', [MenuController::class, 'update']);
    Route::delete('/menu/{menu}', [MenuController::class, 'destroy']);

    Route::get('/profil', [ProfilPerusahaanController::class, 'index']);
    Route::put('/profil', [ProfilPerusahaanController::class, 'update']);

    Route::get('/pesan', [PesanController::class, 'index']);
    Route::get('/pesan/{pesan}', [PesanController::class, 'show']);
    Route::patch('/pesan/{pesan}/read', [PesanController::class, 'markAsRead']);
    Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy']);

    Route::post('/logout', [AuthController::class, 'logout']);
});