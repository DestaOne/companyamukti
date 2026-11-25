@extends('layouts.app')

@section('title', 'Tambah Gambar')
@section('heading', 'Tambah Gambar')

@section('content')
    <x-admin.back-link :href="route('admin.gallery-photos.index')" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.gallery-photos.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <x-ui.input name="title" label="Judul gambar" :value="old('title')" required />
            <x-ui.file-upload name="image" label="Gambar" />
            <p class="text-sm text-admin-muted">Gambar baru ditempatkan di posisi paling akhir. Posisinya bisa dipindahkan dengan drag di halaman Galeri.</p>

            <div class="flex gap-3">
                <x-ui.button type="submit">Simpan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('admin.gallery-photos.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-admin.card>
@endsection
