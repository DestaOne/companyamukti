@extends('layouts.public', ['transparentNav' => true])

@section('title', 'Galeri')
@section('description', 'Sekilas produk dan suasana yang kami hadirkan, dari kebutuhan sehari-hari hingga peralatan khusus.')
@section('og_image', asset('images/hero-galeri.jpg'))

@section('content')
    <x-web.hero
        height="min-h-svh"
        under-nav
        title="Galeri Amukti Bumi"
        description="Sekilas produk dan suasana yang kami hadirkan, dari kebutuhan sehari-hari hingga peralatan khusus."
        image="{{ asset('images/hero-galeri.jpg') }}" />

    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
        <x-web.gallery-grid>
            @foreach ($photos as $photo)
                <button type="button" data-lightbox-trigger data-full="{{ $photo->full_url }}" data-title="{{ $photo->title }}"
                        aria-label="Perbesar foto {{ $photo->title }}"
                        class="group relative cursor-zoom-in overflow-hidden bg-stone-200 text-left {{ $photo->tile_class }}">
                    <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy" decoding="async"
                         class="size-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-900/85 to-transparent p-4 pt-12 text-sm font-semibold uppercase tracking-widest text-white opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-focus-visible:opacity-100">
                        {{ $photo->title }}
                    </span>
                    <span class="absolute right-3 top-3 flex size-9 items-center justify-center bg-white text-navy-900 opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-focus-visible:opacity-100" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="6" /><path d="m20 20-4.5-4.5M11 8.5v5M8.5 11h5" /></svg>
                    </span>
                </button>
            @endforeach
        </x-web.gallery-grid>
    </section>

    <x-web.cta title="Siap bekerja sama dengan Amukti Bumi?" image="{{ asset('images/cta.jpg') }}" />
    {{-- Pratinjau foto: zoom 100-300%, geser dengan drag --}}
    <div data-lightbox class="fixed inset-0 z-[100] hidden bg-black/90" role="dialog" aria-modal="true" aria-label="Pratinjau foto">
        <div data-lightbox-stage class="absolute inset-0 flex touch-none select-none items-center justify-center overflow-hidden">
            <img data-lightbox-img src="" alt="" draggable="false" class="max-h-[82vh] max-w-[92vw] select-none will-change-transform">
        </div>

        <p data-lightbox-caption class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-5 text-center text-sm font-semibold uppercase tracking-widest text-white"></p>

        <div class="absolute right-4 top-4 flex items-center gap-2 text-white">
            <button type="button" data-lightbox-close aria-label="Tutup" class="flex size-11 items-center justify-center bg-brand-600 transition hover:bg-brand-700">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
        </div>

        @foreach (['prev' => ['Sebelumnya', 'm15 6-6 6 6 6', 'left-4'], 'next' => ['Berikutnya', 'm9 6 6 6-6 6', 'right-4']] as $dir => [$label, $path, $pos])
            <button type="button" data-lightbox-{{ $dir }} aria-label="{{ $label }}" class="absolute top-1/2 {{ $pos }} flex size-12 -translate-y-1/2 items-center justify-center border border-white/40 text-white transition hover:bg-white hover:text-navy-900">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="{{ $path }}" /></svg>
            </button>
        @endforeach
    </div>
@endsection
