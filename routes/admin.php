<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\Admin\HomeSectionController;
use App\Http\Controllers\Admin\HomeServiceCardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceItemController;
use App\Http\Controllers\Admin\TentangController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('home-sections')->name('home-sections.')->controller(HomeSectionController::class)
        ->where(['key' => implode('|', array_keys(config('home.sections')))])->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{key}/edit', 'edit')->name('edit');
            Route::put('/{key}', 'update')->name('update');
        });

    Route::get('tentang', [TentangController::class, 'index'])->name('tentang.index');

    Route::get('tentang/kontak', [CompanyProfileController::class, 'edit'])->name('company-profile.edit');
    Route::put('tentang/kontak', [CompanyProfileController::class, 'update'])->name('company-profile.update');

    Route::prefix('logo')->name('brand.')->controller(BrandController::class)
        ->where(['slot' => implode('|', array_keys(config('brand.slots')))])->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/{slot}', 'update')->name('update');
            Route::delete('/{slot}', 'destroy')->name('destroy');
        });

    Route::resource('pesan', MessageController::class)
        ->parameters(['pesan' => 'message'])
        ->names('messages')
        ->only(['index', 'show', 'destroy']);

    Route::get('aktivitas', [ActivityLogController::class, 'index'])->name('activities.index');

    // Urutan harus didaftarkan sebelum resource agar 'urutan' tidak dianggap id foto
    Route::put('galeri/urutan', [GalleryPhotoController::class, 'reorder'])->name('gallery-photos.reorder');
    Route::resource('galeri', GalleryPhotoController::class)
        ->parameters(['galeri' => 'galleryPhoto'])
        ->names('gallery-photos')
        ->only(['index', 'create', 'store', 'update', 'destroy']);

    Route::put('home-service-cards', [HomeServiceCardController::class, 'update'])->name('home-service-cards.update');

    Route::resource('layanan-kategori', ServiceCategoryController::class)
        ->parameters(['layanan-kategori' => 'serviceCategory'])
        ->names('service-categories')
        ->only(['create', 'store', 'edit', 'update']);

    Route::resource('layanan', ServiceItemController::class)
        ->parameters(['layanan' => 'serviceItem'])
        ->names('service-items')
        ->except('show');

});
