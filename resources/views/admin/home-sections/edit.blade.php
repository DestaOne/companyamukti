@extends('layouts.app')

@section('title', 'Edit '.$definition['label'])
@section('heading', 'Edit '.$definition['label'])

@section('content')
    <x-admin.back-link :href="$backUrl" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.home-sections.update', $section->key) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <x-ui.input name="title" label="Judul" :value="old('title', $section->title)" required />

            @if (in_array('description', $definition['fields']))
                <x-ui.textarea name="description" label="{{ $definition['description_label'] ?? 'Deskripsi' }}" :value="old('description', $section->description)" />
            @endif

            @if (in_array('button', $definition['fields']))
                <x-ui.input name="button_text" label="Teks tombol" :value="old('button_text', $section->button_text)" maxlength="40" />
            @endif

            @if (in_array('secondary_button', $definition['fields']))
                <x-ui.input name="secondary_button_text" label="Teks tombol kedua" :value="old('secondary_button_text', $section->secondary_button_text)" maxlength="40" />
            @endif

            @if (in_array('image', $definition['fields']))
                <x-ui.file-upload name="image" label="Gambar (kosongkan jika tidak diganti)" :current="$section->image_url" />
            @endif

            <div class="flex gap-3">
                <x-ui.button type="submit">Simpan</x-ui.button>
                <x-ui.button variant="secondary" :href="$backUrl">Batal</x-ui.button>
            </div>
        </form>
    </x-admin.card>
@endsection
