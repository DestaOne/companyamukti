<?php

// Pesan validasi berbahasa Indonesia untuk aturan yang dipakai projek ini. Aturan lain memakai bahasa Inggris (fallback).
return [
    'array' => ':Attribute harus berupa daftar.',
    'distinct' => ':Attribute tidak boleh sama dengan isian lain.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'file' => ':Attribute harus berupa file.',
    'image' => ':Attribute harus berupa gambar.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'mimes' => 'Format :attribute harus :values.',
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'uploaded' => ':Attribute gagal diunggah. Ukuran file kemungkinan terlalu besar (maksimal 2 MB).',

    'max' => [
        'array' => ':Attribute maksimal berisi :max item.',
        'file' => 'Ukuran :attribute terlalu besar, maksimal :max KB.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'array' => ':Attribute minimal berisi :min item.',
        'file' => 'Ukuran :attribute minimal :min KB.',
        'string' => ':Attribute minimal :min karakter.',
    ],

    'attributes' => [
        'title' => 'judul',
        'description' => 'deskripsi',
        'image' => 'gambar',
        'name' => 'nama',
        'phone' => 'telepon',
        'subject' => 'subjek',
        'message' => 'pesan',
        'address' => 'alamat',
        'navbar_logo' => 'logo navbar',
        'footer_logo' => 'logo footer',
        'favicon' => 'favicon',
    ],
];
