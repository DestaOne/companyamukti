@extends('layouts.app')

@section('title', 'Tambah Layanan')
@section('heading', 'Tambah Layanan')

@section('content')
    <x-admin.back-link :href="route('admin.service-items.index')" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.service-items.store') }}" enctype="multipart/form-data" class="space-y-5">
            @include('admin.service-items._form')
        </form>
    </x-admin.card>
@endsection
