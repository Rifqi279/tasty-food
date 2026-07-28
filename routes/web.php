<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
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
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Profil Admin: /admin/profil
    Route::get('/profil', [AdminController::class, 'profil'])->name('admin.profil');
    Route::put('/profil', [AdminController::class, 'updateProfil'])->name('admin.profil.update');

    // CRUD Berita: /admin/berita
    Route::get('/berita', [AdminController::class, 'berita'])->name('admin.berita');
    Route::get('/berita/create', [AdminController::class, 'createBerita'])->name('admin.berita.create');
    Route::post('/berita', [AdminController::class, 'storeBerita'])->name('admin.berita.store');
    Route::get('/berita/{berita}/edit', [AdminController::class, 'editBerita'])->name('admin.berita.edit');
    Route::put('/berita/{berita}', [AdminController::class, 'updateBerita'])->name('admin.berita.update');
    Route::delete('/berita/{berita}', [AdminController::class, 'destroyBerita'])->name('admin.berita.destroy');

    // CRUD Galeri: /admin/galeri
    Route::get('/galeri', [AdminController::class, 'galeri'])->name('admin.galeri');
    Route::get('/galeri/create', [AdminController::class, 'createGaleri'])->name('admin.galeri.create');
    Route::post('/galeri', [AdminController::class, 'storeGaleri'])->name('admin.galeri.store');
    Route::get('/galeri/{galeri}/edit', [AdminController::class, 'editGaleri'])->name('admin.galeri.edit');
    Route::put('/galeri/{galeri}', [AdminController::class, 'updateGaleri'])->name('admin.galeri.update');
    Route::delete('/galeri/{galeri}', [AdminController::class, 'destroyGaleri'])->name('admin.galeri.destroy');

    // CRUD Menu: /admin/menu
    Route::get('/menu', [AdminController::class, 'menu'])->name('admin.menu');
    Route::get('/menu/create', [AdminController::class, 'createMenu'])->name('admin.menu.create');
    Route::post('/menu', [AdminController::class, 'storeMenu'])->name('admin.menu.store');
    Route::get('/menu/{menu}/edit', [AdminController::class, 'editMenu'])->name('admin.menu.edit');
    Route::put('/menu/{menu}', [AdminController::class, 'updateMenu'])->name('admin.menu.update');
    Route::delete('/menu/{menu}', [AdminController::class, 'destroyMenu'])->name('admin.menu.destroy');

    // CRUD Pesan: /admin/pesan
    Route::get('/pesan', [AdminController::class, 'pesan'])->name('admin.pesan');
    Route::get('/pesan/{pesan}', [AdminController::class, 'showPesan'])->name('admin.pesan.show');
    Route::delete('/pesan/{pesan}', [AdminController::class, 'destroyPesan'])->name('admin.pesan.destroy');
});

require __DIR__.'/auth.php';