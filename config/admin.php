<?php

return [
    'name' => env('ADMIN_NAME', 'Admin'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),

    // Pembatasan percobaan login. Ubah durasi kunci di sini, atau lewat LOGIN_LOCKOUT_SECONDS di .env
    'login' => [
        'max_attempts' => (int) env('LOGIN_MAX_ATTEMPTS', 3), // salah sebanyak ini → tombol login terkunci
        'lockout_seconds' => (int) env('LOGIN_LOCKOUT_SECONDS', 5), // lama tombol terkunci (detik)
        'attempt_window' => 300, // kesalahan dihitung dalam rentang ini (detik)
    ],

    // Halaman publik yang bisa dikelola dari panel admin (kunci = segmen URL = nama route publik)
    'sections' => [
        'home' => ['group' => 'Konten', 'label' => 'Home', 'route' => 'admin.home-sections.index', 'active' => 'admin.home-sections.*', 'icon' => 'M2.25 12 11.2 3.05a1.13 1.13 0 0 1 1.6 0L21.75 12M4.5 9.75V19.9c0 .62.5 1.1 1.13 1.1H9.75v-4.88c0-.62.5-1.12 1.13-1.12h2.25c.62 0 1.12.5 1.12 1.13V21h4.13c.62 0 1.12-.5 1.12-1.13V9.75M8.25 21h8.25'],
        'layanan' => ['group' => 'Konten', 'label' => 'Layanan', 'route' => 'admin.service-items.index', 'active' => 'admin.service-*', 'icon' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25a2.25 2.25 0 0 1-2.25-2.25v-2.25Z'],
        'tentang' => ['group' => 'Konten', 'label' => 'Tentang', 'route' => 'admin.tentang.index', 'active' => ['admin.tentang.*', 'admin.company-profile.*'], 'icon' => 'm11.25 11.25.04-.02a.75.75 0 0 1 1.06.85l-.7 2.8a.75.75 0 0 0 1.06.85l.04-.02M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.01'],
        'galeri' => ['group' => 'Konten', 'label' => 'Galeri', 'route' => 'admin.gallery-photos.index', 'active' => 'admin.gallery-photos.*', 'icon' => 'm2.25 15.75 5.16-5.16a2.25 2.25 0 0 1 3.18 0l5.16 5.16m-1.5-1.5 1.41-1.41a2.25 2.25 0 0 1 3.18 0l2.25 2.25M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75a1.5 1.5 0 0 0-1.5 1.5v15A1.5 1.5 0 0 0 3.75 21Zm10.5-11.25h.01v.01h-.01V9.75Z'],
        'aktivitas' => ['group' => 'Sistem', 'label' => 'Aktivitas', 'route' => 'admin.activities.index', 'active' => 'admin.activities.*', 'icon' => 'M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
    ],

    // Zona waktu untuk menampilkan jam di log aktivitas (data disimpan dalam zona waktu aplikasi)
    'timezone' => env('ADMIN_TIMEZONE', 'Asia/Makassar'),

    // Pilihan ikon kategori layanan (path SVG => nama)
    'category_icons' => [
        'M6 2v8a3 3 0 0 0 3 3v9M9 2v8M12 2v8a3 3 0 0 1-3 3M18 2c-2 1.5-3 4-3 7s1 4 3 4v9' => 'Makanan',
        'M4 5h16v10H4V5Zm4 14h8m-4-4v4' => 'Komputer',
        'M3 11 12 4l9 7M5 10v10h14V10M10 20v-6h4v6' => 'Rumah',
        'M8 3 3 6l2 4 3-1v12h8V9l3 1 2-4-5-3a4 4 0 0 1-8 0Z' => 'Pakaian',
        'm4 20 1-5L16 4l4 4L9 19l-5 1Zm9-13 4 4' => 'Pensil',
        'M10 3h4v7h7v4h-7v7h-4v-7H3v-4h7V3Z' => 'Kesehatan',
    ],
];
