<?php

// Isi bawaan halaman Home. Dipakai selama bagian belum pernah diedit di admin (belum ada baris di tabel home_sections).
// 'fields' menentukan kolom yang tampil di form edit ('button' = teks tombol utama, 'secondary_button' = tombol kedua).
return [
    // Card layanan di Home: jumlah card dan warna tiap card (berurutan)
    'service_cards' => [
        'slots' => 5,
        'colors' => ['bg-brand-600', 'bg-navy-900', 'bg-navy-700', 'bg-brand-700', 'bg-navy-500'],
    ],

    'sections' => [
        'hero' => [
            'label' => 'Hero',
            'fields' => ['title', 'description', 'button', 'secondary_button', 'image'],
            'button_text' => 'Hubungi Kami',
            'secondary_button_text' => 'Lihat Layanan',
            'title' => 'Kebutuhan Anda Solusinya Ada di Sini',
            'description' => 'Semua kebutuhan anda dalam satu tempat, dari layanan hingga produk berkualitas. Temukan solusi terbaik untuk kebutuhan Anda bersama kami.',
            'image' => 'images/hero-home.jpg',
        ],
        'services' => [
            'label' => 'Judul Layanan Kami',
            'fields' => ['title', 'description'],
            'title' => 'Layanan Kami',
            'description' => 'Beragam layanan perdagangan eceran untuk memenuhi kebutuhan sehari-hari hingga kebutuhan khusus Anda.',
        ],
        'advantages' => [
            'label' => 'Judul Keunggulan Kami',
            'fields' => ['title', 'description'],
            'title' => 'Keunggulan Kami',
            'description' => 'Amukti Bumi menghadirkan beragam produk perdagangan eceran dengan pilihan yang lengkap, kualitas terjaga, dan layanan yang praktis.',
        ],
        'advantage-1' => [
            'label' => 'Card Keunggulan 1',
            'fields' => ['title', 'description', 'image'],
            'icon' => 'M12 3 3 7.5v9L12 21l9-4.5v-9L12 3Zm0 9 9-4.5M12 12v9M12 12 3 7.5',
            'title' => 'Produk Lengkap',
            'description' => 'Dari makanan dan minuman, pakaian, furnitur, hingga komputer dan perlengkapan rumah tangga, semua tersedia dalam satu tempat.',
            'image' => 'images/hero-layanan.jpg',
        ],
        'advantage-2' => [
            'label' => 'Card Keunggulan 2',
            'fields' => ['title', 'description', 'image'],
            'icon' => 'M12 3 4 6v5.5c0 4.6 3.2 8.2 8 9.5 4.8-1.3 8-4.9 8-9.5V6l-8-3Zm-3.5 9 2.5 2.5 4.5-5',
            'title' => 'Kualitas Terpilih',
            'description' => 'Setiap produk kami pilih dengan cermat agar sesuai kebutuhan dan layak dipercaya, mulai dari kebutuhan sehari-hari hingga peralatan khusus.',
            'image' => 'images/hero-galeri.jpg',
        ],
        'advantage-3' => [
            'label' => 'Card Keunggulan 3',
            'fields' => ['title', 'description', 'image'],
            'icon' => 'M13 2 4 14h7l-1 8 9-12h-7l1-8Z',
            'title' => 'Mudah dan Praktis',
            'description' => 'Tidak perlu berpindah-pindah toko. Cukup hubungi kami, dan kami bantu temukan produk yang Anda butuhkan.',
            'image' => 'images/layanan/02.jpg',
        ],
        'cta' => [
            'label' => 'Ajakan (CTA)',
            'fields' => ['title', 'button', 'image'],
            'button_text' => 'Hubungi Kami',
            'title' => 'Siap bekerja sama dengan Amukti Bumi?',
            'image' => 'images/cta.jpg',
        ],
        'tentang-hero' => [
            'label' => 'Hero Halaman Tentang',
            'fields' => ['title', 'description', 'image'],
            'return' => 'admin.tentang.index',
            'title' => 'Mitra Tepercaya untuk Beragam Kebutuhan Anda',
            'description' => 'Amukti Bumi adalah perusahaan perdagangan eceran di Jimbaran, Badung, yang menghadirkan beragam produk, dari kebutuhan sehari-hari hingga peralatan khusus. Kenali lebih dekat siapa kami, apa yang kami tawarkan, dan bagaimana kami dapat membantu Anda.',
            'image' => 'images/hero-about.jpg',
        ],
        'tentang-background' => [
            'label' => 'Latar Belakang',
            'fields' => ['title', 'description', 'image'],
            'description_label' => 'Deskripsi (pisahkan paragraf dengan baris kosong)',
            'return' => 'admin.tentang.index',
            'title' => 'Latar Belakang',
            'description' => "Amukti Bumi adalah perusahaan yang bergerak di bidang perdagangan eceran, berlokasi di Jimbaran, Kuta Selatan, Badung. Kami hadir untuk memudahkan masyarakat memenuhi beragam kebutuhan sehari-hari maupun kebutuhan khusus dari satu tempat.\n\nCakupan usaha kami luas, mulai dari makanan dan minuman, pakaian, furnitur, hingga komputer, perlengkapan rumah tangga, dan peralatan khusus lainnya.\n\nKami berkomitmen menghadirkan produk yang dipilih dengan cermat dan pelayanan yang jujur, agar setiap pelanggan merasa terbantu.",
            'image' => 'images/hero-home.jpg',
        ],
        'tentang-vision' => [
            'label' => 'Visi',
            'fields' => ['title', 'description'],
            'return' => 'admin.tentang.index',
            'title' => 'Visi',
            'description' => 'Menjadi mitra tepercaya masyarakat dalam memenuhi beragam kebutuhan melalui produk yang lengkap dan berkualitas.',
        ],
        'tentang-mission' => [
            'label' => 'Misi',
            'fields' => ['title', 'description'],
            'description_label' => 'Daftar misi (satu misi per baris)',
            'return' => 'admin.tentang.index',
            'title' => 'Misi',
            'description' => "Menyediakan beragam produk kebutuhan dalam satu tempat dengan pilihan yang lengkap.\nMenjaga kualitas produk dan kejujuran dalam setiap transaksi.\nMemberikan layanan yang ramah, cepat, dan praktis bagi setiap pelanggan.\nMembangun hubungan jangka panjang yang saling menguntungkan dengan pelanggan dan mitra.",
        ],
        'tentang-cta' => [
            'label' => 'Ajakan Halaman Tentang (CTA)',
            'fields' => ['title', 'button', 'image'],
            'button_text' => 'Hubungi Kami',
            'return' => 'admin.tentang.index',
            'title' => 'Siap bekerja sama dengan Amukti Bumi?',
            'image' => 'images/cta.jpg',
        ],
        'layanan-hero' => [
            'label' => 'Hero Halaman Layanan',
            'fields' => ['title', 'description', 'image'],
            'return' => 'admin.service-items.index',
            'title' => 'Satu Tempat untuk Beragam Kebutuhan Anda',
            'description' => 'Dari kebutuhan sehari-hari hingga peralatan khusus, temukan layanan perdagangan eceran Amukti Bumi sesuai kebutuhan Anda.',
            'image' => 'images/hero-layanan.jpg',
        ],
        'layanan-cta' => [
            'label' => 'Ajakan Halaman Layanan (CTA)',
            'fields' => ['title', 'button', 'image'],
            'button_text' => 'Hubungi Kami',
            'return' => 'admin.service-items.index', // halaman tujuan setelah simpan/batal
            'title' => 'Siap bekerja sama dengan Amukti Bumi?',
            'image' => 'images/cta.jpg',
        ],
    ],
];
