@extends('layouts.app')

@section('title', 'Home')
@section('heading', 'Home')

@section('content')
    <p class="mb-4 text-sm text-admin-muted">Tampilan halaman Home. Arahkan kursor ke sebuah bagian, lalu klik untuk mengeditnya.</p>

    <div class="-mx-4 overflow-hidden border-y border-admin-line bg-white md:-mx-8">
        {{-- Hero --}}
        <x-admin.preview-block :href="route('admin.home-sections.edit', 'hero')" label="Hero">
            <x-web.hero height="min-h-[32rem]" :title="$sections['hero']->title" :description="$sections['hero']->description" :image="$sections['hero']->image_url">
                <span class="bg-brand-600 px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-white">{{ $sections['hero']->button_text }}</span>
                <span class="border border-white px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-white">{{ $sections['hero']->secondary_button_text }}</span>
            </x-web.hero>
        </x-admin.preview-block>

        {{-- Layanan Kami --}}
        <section class="pt-16 md:pt-24">
            <x-admin.preview-block :href="route('admin.home-sections.edit', 'services')" label="Judul Layanan" class="py-4">
                <x-web.section-heading :title="$sections['services']->title" :description="$sections['services']->description" />
            </x-admin.preview-block>

            {{-- Card layanan: pilih layanan untuk tiap card, lalu simpan --}}
            <form method="POST" action="{{ route('admin.home-service-cards.update') }}" class="mx-auto mt-6 max-w-6xl px-4 sm:px-6">
                @csrf
                @method('PUT')

                <p class="mb-4 text-sm text-admin-muted">Pilih layanan yang tampil di tiap card, lalu klik Simpan. Layanan baru dikelola dari menu Layanan.</p>

                @if ($errors->any())
                    <p class="mb-4 text-sm text-brand-700" role="alert">{{ $errors->first() }}</p>
                @endif

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ($serviceSlots as $position => $service)
                        <x-admin.service-card-picker :position="$position" :services="$serviceChoices" :selected="$service->id" :color="config('home.service_cards.colors')[$position - 1]" />
                    @endforeach
                </div>

                <x-ui.button class="mt-6" type="submit">Simpan Layanan Home</x-ui.button>
            </form>
        </section>

        {{-- Keunggulan Kami --}}
        <section class="pb-16 pt-8 md:pb-24">
            <x-admin.preview-block :href="route('admin.home-sections.edit', 'advantages')" label="Judul Keunggulan" class="py-4">
                <x-web.section-heading :title="$sections['advantages']->title" :description="$sections['advantages']->description" />
            </x-admin.preview-block>

            <div class="mx-auto mt-12 grid max-w-6xl gap-6 px-4 sm:px-6 md:grid-cols-3">
                @foreach (['advantage-1', 'advantage-2', 'advantage-3'] as $key)
                    <x-admin.preview-block :href="route('admin.home-sections.edit', $key)" :label="config('home.sections.'.$key.'.label')" class="isolate flex aspect-[4/5] flex-col justify-end overflow-hidden bg-navy-900 text-white">
                        <img src="{{ $sections[$key]->image_url }}" alt="" class="absolute inset-0 -z-20 size-full object-cover">
                        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-navy-900/90 via-navy-900/30 to-transparent"></div>
                        <div class="p-6">
                            <svg class="size-10 text-brand-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="{{ config('home.sections.'.$key.'.icon') }}"/></svg>
                            <h3 class="mt-3 text-2xl font-bold uppercase tracking-tight">{{ $sections[$key]->title }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-stone-200">{{ $sections[$key]->description }}</p>
                        </div>
                    </x-admin.preview-block>
                @endforeach
            </div>
        </section>

        {{-- CTA --}}
        <x-admin.cta-preview :section="$sections['cta']" key="cta" />
    </div>
@endsection
