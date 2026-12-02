<?php

use App\Models\BrandSetting;
use App\Models\CompanyProfile;
use App\Models\GalleryPhoto;
use App\Models\HomeSection;
use App\Models\HomeServiceCard;
use App\Models\ServiceCategory;
use App\Models\ServiceItem;

// Teks log aktivitas admin (menu Sistem > Aktivitas)
return [
    // Kata kerja kegiatan, dipakai di kolom "Kegiatan"
    'actions' => [
        'created' => 'Menambah',
        'updated' => 'Mengubah',
        'deleted' => 'Menghapus',
    ],

    // Model yang dicatat otomatis (trait LogsActivity): label kegiatan, lokasi (menu admin), dan kolom nama
    'subjects' => [
        ServiceItem::class => ['label' => 'layanan', 'location' => 'Layanan', 'name' => 'title'],
        ServiceCategory::class => ['label' => 'kategori layanan', 'location' => 'Layanan', 'name' => 'tab'],
        HomeSection::class => ['label' => 'bagian halaman', 'location' => 'Home', 'name' => 'title'], // lokasi diatur HomeSection::activityLocation()
        HomeServiceCard::class => ['label' => 'card layanan di Home', 'location' => 'Home', 'name' => null],
        GalleryPhoto::class => ['label' => 'foto galeri', 'location' => 'Galeri', 'name' => 'title'],
        BrandSetting::class => ['label' => 'logo website', 'location' => 'Logo', 'name' => null],
        CompanyProfile::class => ['label' => 'kontak perusahaan', 'location' => 'Tentang', 'name' => null],
    ],

    // Kegiatan login/logout (event autentikasi Laravel)
    'auth' => [
        'login' => 'Login ke dashboard',
        'logout' => 'Logout dari dashboard',
        'failed' => 'Gagal login',
    ],
    'auth_location' => 'Login',
];
