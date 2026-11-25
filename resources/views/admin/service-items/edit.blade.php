@extends('layouts.app')

@section('title', 'Edit Layanan')
@section('heading', 'Edit Layanan')

@section('content')
    <x-admin.back-link :href="route('admin.service-items.index')" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.service-items.update', $service) }}" enctype="multipart/form-data" class="space-y-5">
            @method('PUT')
            @include('admin.service-items._form')
        </form>
    </x-admin.card>
@endsection
