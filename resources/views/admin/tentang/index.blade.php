@extends('layouts.app')

@section('title', 'Tentang')
@section('heading', 'Tentang')

@section('content')
    <p class="mb-4 text-sm text-admin-muted">Tampilan halaman Tentang. Arahkan kursor ke sebuah bagian, lalu klik untuk mengeditnya.</p>

    <div class="-mx-4 overflow-hidden border-y border-admin-line bg-white md:-mx-8">
        <x-admin.preview-block :href="route('admin.home-sections.edit', 'tentang-hero')" label="Hero">
            <x-web.hero height="min-h-[26rem]" :title="$hero->title" :description="$hero->description" :image="$hero->image_url" />
        </x-admin.preview-block>

        {{-- Latar belakang --}}
        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
            <x-admin.preview-block :href="route('admin.home-sections.edit', 'tentang-background')" label="Latar Belakang" class="p-2">
                <x-web.about-background :title="$background->title" :image="$background->image_url" :paragraphs="$backgroundParagraphs" />
            </x-admin.preview-block>
        </section>

        {{-- Visi & misi --}}
        <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 md:pb-24">
            <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">02 &middot; Arah Kami</p>
            <div class="mt-6 grid gap-6 md:grid-cols-2 md:gap-10">
                <x-admin.preview-block :href="route('admin.home-sections.edit', 'tentang-vision')" label="Visi" class="p-4">
                    <x-web.about-vision :title="$vision->title" :text="$vision->description" />
                </x-admin.preview-block>
                <x-admin.preview-block :href="route('admin.home-sections.edit', 'tentang-mission')" label="Misi" class="p-4">
                    <x-web.about-mission :title="$missionHeading->title" :items="$missions" />
                </x-admin.preview-block>
            </div>
        </section>

        {{-- Kontak (formulir pesan hanya tampil di halaman publik) --}}
        <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 md:pb-24">
            <x-admin.preview-block :href="route('admin.company-profile.edit')" label="Hubungi Kami" class="max-w-2xl p-4">
                <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">03 &middot; Terhubung</p>
                <h2 class="mt-4 text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">{{ $company->contact_title }}</h2>
                <p class="mt-6 text-lg leading-relaxed text-stone-600">{{ $company->contact_description }}</p>
                <x-web.contact-list plain class="mt-8" :contacts="$contacts" />
            </x-admin.preview-block>
        </section>

        <x-admin.cta-preview :section="$cta" key="tentang-cta" />
    </div>
@endsection
