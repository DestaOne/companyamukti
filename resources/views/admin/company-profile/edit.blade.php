@extends('layouts.app')

@section('title', 'Edit Hubungi Kami')
@section('heading', 'Edit Hubungi Kami')

@section('content')
    <x-admin.back-link :href="route('admin.tentang.index')" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.company-profile.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <x-ui.input name="contact_title" label="Judul" :value="old('contact_title', $profile->contact_title)" required />
            <x-ui.textarea name="contact_description" label="Deskripsi" :value="old('contact_description', $profile->contact_description)" />
            <x-ui.textarea name="address" label="Alamat" :value="old('address', $profile->address)" required />
            <x-ui.input name="email" type="email" label="Email (juga menjadi tujuan formulir pesan dan tampil di footer)" :value="old('email', $profile->email)" required />
            <x-ui.input name="phone" type="tel" label="Telepon" :value="old('phone', $profile->phone)" required />

            <div class="flex gap-3">
                <x-ui.button type="submit">Simpan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('admin.tentang.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-admin.card>
@endsection
