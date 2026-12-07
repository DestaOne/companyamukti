@extends('layouts.public', ['transparentNav' => true])

@section('title', 'Home')
@section('description', $hero->description)
@section('og_image', $hero->image_url)

@section('content')
    <x-web.hero
        height="min-h-svh"
        under-nav
        :title="$hero->title"
        :description="$hero->description"
        :image="$hero->image_url">
        <a href="{{ route('tentang') }}#kontak" class="bg-brand-600 px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-white hover:bg-brand-700">{{ $hero->button_text }}</a>
        <a href="{{ route('layanan') }}" class="border border-white px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-white hover:bg-white hover:text-navy-900">{{ $hero->secondary_button_text }}</a>
    </x-web.hero>

    <section class="py-16 md:py-24">
        <x-web.section-heading :title="$servicesHeading->title" :description="$servicesHeading->description" />
        <x-web.services-carousel class="mt-6" :services="$serviceCards" />
    </section>

    <section class="pb-16 md:pb-24">
        <x-web.section-heading :title="$advantagesHeading->title" :description="$advantagesHeading->description" />
        <x-web.advantages class="mt-12" :items="$advantageItems" />
    </section>

    <x-web.cta :title="$cta->title" :image="$cta->image_url" :label="$cta->button_text" />
@endsection
