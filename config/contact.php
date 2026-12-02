<?php

// Batas pengiriman pesan dari formulir "Hubungi Kami" per alamat IP.
// Ubah di sini, atau lewat CONTACT_MAX_MESSAGES dan CONTACT_WINDOW_MINUTES di .env
return [
    'max_messages' => (int) env('CONTACT_MAX_MESSAGES', 10), // jumlah pesan maksimal per IP
    'window_minutes' => (int) env('CONTACT_WINDOW_MINUTES', 60), // dalam rentang waktu ini (menit)
];
