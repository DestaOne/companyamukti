@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('heading', 'Edit Kategori')

@section('content')
    <x-admin.back-link :href="route('admin.service-items.index')" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.service-categories.update', $category) }}" class="space-y-5">
            @method('PUT')
            @include('admin.service-categories._form')
        </form>
    </x-admin.card>
@endsection
