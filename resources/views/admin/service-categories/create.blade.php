@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('heading', 'Tambah Kategori')

@section('content')
    <x-admin.back-link :href="route('admin.service-items.index')" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.service-categories.store') }}" class="space-y-5">
            @include('admin.service-categories._form')
        </form>
    </x-admin.card>
@endsection
