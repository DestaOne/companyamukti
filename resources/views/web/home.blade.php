<x-layouts.app title="Home" transparent-nav>
    <x-hero
        height="min-h-svh"
        under-nav
        title="Kebutuhan Anda Solusinya Ada di Sini"
        description="Semua kebutuhan anda dalam satu tempat, dari layanan hingga produk berkualitas. Temukan solusi terbaik untuk kebutuhan Anda bersama kami.  "
        image="{{ asset('images/hero-home.jpg') }}">
        <a href="{{ route('tentang') }}#kontak" class="bg-brand-600 px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-white hover:bg-brand-700">Hubungi Kami</a>
        <a href="{{ route('layanan') }}" class="border border-white px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-white hover:bg-white hover:text-navy-900">Lihat Layanan</a>
    </x-hero>

    <section class="py-16 md:py-24">
        <x-section-heading
            title="Layanan Kami"
            description="Beragam layanan perdagangan eceran untuk memenuhi kebutuhan sehari-hari hingga kebutuhan khusus Anda." />
        <x-services-carousel class="mt-6" />
    </section>

    <section class="pb-16 md:pb-24">
        <x-section-heading
            title="Keunggulan Kami"
            description="Amukti Bumi menghadirkan beragam produk perdagangan eceran dengan pilihan yang lengkap, kualitas terjaga, dan layanan yang praktis." />
        <x-advantages class="mt-12" />
    </section>

    <x-cta title="Siap bekerja sama dengan Amukti Bumi?" image="{{ asset('images/cta.jpg') }}" />
</x-layouts.app>
