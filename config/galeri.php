<?php

// 'tiles': ukuran tile bento grid (4 kolom di desktop) menurut urutan posisi, berulang bila foto lebih banyak.
// 'photos': foto awal untuk GallerySeeder (semua berasal dari Unsplash, lihat config/image_credits.php);
// setelah itu foto dikelola dari admin (tabel gallery_photos). 'full' opsional: versi besar untuk pratinjau.
return [
    'tiles' => [
        'col-span-2 md:row-span-2',
        '',
        '',
        'col-span-2',
        'md:row-span-2',
        'col-span-2',
        '',
        'col-span-2',
        'col-span-2 md:col-span-1',
    ],

    'photos' => [
        ['src' => 'images/hero-home.jpg', 'title' => 'Toko Kami'],
        ['src' => 'images/layanan/08.jpg', 'title' => 'Pakaian'],
        ['src' => 'images/layanan/11.jpg', 'title' => 'Alat Fotografi'],
        ['src' => 'images/hero-layanan.jpg', 'title' => 'Beragam Kebutuhan'],
        ['src' => 'images/layanan/04.jpg', 'title' => 'Furnitur'],
        ['src' => 'images/layanan/01.jpg', 'title' => 'Buah Segar'],
        ['src' => 'images/layanan/10.jpg', 'title' => 'Peralatan Olahraga'],
        ['src' => 'images/hero-about.jpg', 'title' => 'Etalase Toko'],
        ['src' => 'images/layanan/02.jpg', 'title' => 'Komputer & Perlengkapan'],
        ['src' => 'images/hero-galeri.jpg', 'title' => 'Rak Produk'],
        ['src' => 'images/layanan/07.jpg', 'title' => 'Perlengkapan Rumah Tangga'],
        ['src' => 'images/layanan/12.jpg', 'title' => 'Alat Laboratorium'],
        ['src' => 'images/layanan/06.jpg', 'title' => 'Karpet & Permadani'],
        ['src' => 'images/layanan/05.jpg', 'title' => 'Peralatan Penerangan'],
        ['src' => 'images/cta.jpg', 'title' => 'Kerja Sama'],
        ['src' => 'images/layanan/03.jpg', 'title' => 'Piranti Lunak'],
        ['src' => 'images/layanan/09.jpg', 'title' => 'Alat Tulis'],
    ],
];
