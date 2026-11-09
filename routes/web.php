<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/layanan', 'layanan')->name('layanan');
Route::get('/layanan/{slug}', function (string $slug) {
    foreach (config('layanan') as $category) {
        foreach ($category['services'] as $service) {
            if ($service['slug'] === $slug) {
                return view('layanan-detail', compact('category', 'service'));
            }
        }
    }

    abort(404);
})->name('layanan.detail');
Route::view('/tentang', 'tentang')->name('tentang');
Route::view('/galeri', 'galeri')->name('galeri');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('kontak.kirim');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::view('/', 'dashboard')->name('dashboard');
    Route::get('/{section}', function (string $section) {
        $sections = ['home' => 'Home', 'layanan' => 'Layanan', 'tentang' => 'Tentang', 'galeri' => 'Galeri'];
        abort_unless(isset($sections[$section]), 404);

        return view('dashboard-section', ['label' => $sections[$section], 'publicRoute' => $section]);
    })->name('dashboard.section');
});

require __DIR__.'/auth.php';
