<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PesanController;
use App\Http\Controllers\Admin\ProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Pengunjung Website)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [PageController::class, 'detailBerita'])->name('berita.detail');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PageController::class, 'storeKontak'])->name('kontak.store');

/*
|--------------------------------------------------------------------------
| Admin CMS Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth'])->group(function () {
    
    // Dashboard Admin: /admin
    Route::get('/', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

    // Profil Admin: /admin/profil
    Route::get('/profil', [ProfilController::class, 'profil'])->name('admin.profil');
    Route::put('/profil', [ProfilController::class, 'updateProfil'])->name('admin.profil.update');

    // CRUD Berita: /admin/berita
    Route::get('/berita', [BeritaController::class, 'berita'])->name('admin.berita');
    Route::get('/berita/create', [BeritaController::class, 'createBerita'])->name('admin.berita.create');
    Route::post('/berita', [BeritaController::class, 'storeBerita'])->name('admin.berita.store');
    Route::get('/berita/{berita}/edit', [BeritaController::class, 'editBerita'])->name('admin.berita.edit');
    Route::put('/berita/{berita}', [BeritaController::class, 'updateBerita'])->name('admin.berita.update');
    Route::delete('/berita/{berita}', [BeritaController::class, 'destroyBerita'])->name('admin.berita.destroy');

    // CRUD Galeri: /admin/galeri
    Route::get('/galeri', [GaleriController::class, 'galeri'])->name('admin.galeri');
    Route::get('/galeri/create', [GaleriController::class, 'createGaleri'])->name('admin.galeri.create');
    Route::post('/galeri', [GaleriController::class, 'storeGaleri'])->name('admin.galeri.store');
    Route::get('/galeri/{galeri}/edit', [GaleriController::class, 'editGaleri'])->name('admin.galeri.edit');
    Route::put('/galeri/{galeri}', [GaleriController::class, 'updateGaleri'])->name('admin.galeri.update');
    Route::delete('/galeri/{galeri}', [GaleriController::class, 'destroyGaleri'])->name('admin.galeri.destroy');

    // CRUD Menu: /admin/menu
    Route::get('/menu', [MenuController::class, 'menu'])->name('admin.menu');
    Route::get('/menu/create', [MenuController::class, 'createMenu'])->name('admin.menu.create');
    Route::post('/menu', [MenuController::class, 'storeMenu'])->name('admin.menu.store');
    Route::get('/menu/{menu}/edit', [MenuController::class, 'editMenu'])->name('admin.menu.edit');
    Route::put('/menu/{menu}', [MenuController::class, 'updateMenu'])->name('admin.menu.update');
    Route::delete('/menu/{menu}', [MenuController::class, 'destroyMenu'])->name('admin.menu.destroy');

    // CRUD Pesan: /admin/pesan
    Route::get('/pesan', [PesanController::class, 'pesan'])->name('admin.pesan');
    Route::get('/pesan/{pesan}', [PesanController::class, 'showPesan'])->name('admin.pesan.show');
    Route::delete('/pesan/{pesan}', [PesanController::class, 'destroyPesan'])->name('admin.pesan.destroy');
});

require __DIR__.'/auth.php';