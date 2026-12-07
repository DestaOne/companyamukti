<?php

use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\GaleriController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LayananController;
use App\Http\Controllers\Web\SeoController;
use App\Http\Controllers\Web\TentangController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
Route::get('/layanan/{slug}', [LayananController::class, 'show'])->name('layanan.detail');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:contact')->name('kontak.kirim');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
