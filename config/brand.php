<?php

// Logo yang bisa diganti dari admin (menu Sistem > Logo). Kunci = nama kolom di tabel brand_settings
return [
    'slots' => [
        'navbar_logo' => [
            'label' => 'Logo Navbar',
            'description' => 'Tampil di navbar website, dan juga di sidebar admin serta halaman login.',
            'default' => 'images/logo.png',
        ],
        'footer_logo' => [
            'label' => 'Logo Footer',
            'description' => 'Tampil di footer website. Di footer logo diubah menjadi putih, jadi gunakan logo dengan latar transparan (PNG).',
            'default' => 'images/logo.png',
        ],
        'favicon' => [
            'label' => 'Ikon Tab Browser (Favicon)',
            'description' => 'Ikon kecil di tab browser. Gunakan gambar persegi. Boleh format ICO.',
            'default' => 'images/favicon.jpg',
        ],
    ],

    'directory' => 'brand', // folder penyimpanan di disk public
];
