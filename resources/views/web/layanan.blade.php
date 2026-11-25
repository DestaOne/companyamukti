@php $categories = config('layanan'); @endphp

<x-layouts.app title="Layanan" transparent-nav>
    <x-hero
        height="min-h-svh"
        under-nav
        title="Satu Tempat untuk Beragam Kebutuhan Anda"
        description="Dari kebutuhan sehari-hari hingga peralatan khusus, temukan layanan perdagangan eceran Amukti Bumi sesuai kebutuhan Anda."
        image="{{ asset('images/hero-layanan.jpg') }}" />

    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24" data-services>
        <x-section-heading data-services-start class="scroll-mt-28"
            title="Layanan Kami"
            description="Pilih klasifikasi untuk menyaring layanan, atau tekan lagi untuk menampilkan semuanya." />

        {{-- Pilihan klasifikasi --}}
        <div role="tablist" data-service-tablist aria-label="Klasifikasi layanan" class="mt-12 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4">
            @foreach ($categories as $i => $category)
                <button type="button" role="tab" id="tab-{{ $category['slug'] }}" data-service-tab="{{ $category['slug'] }}"
                        aria-controls="panel-{{ $category['slug'] }}" aria-selected="false"
                        class="group relative flex min-h-32 flex-col justify-between border border-stone-200 bg-white p-4 text-left transition duration-300 hover:-translate-y-1 hover:border-navy-900 hover:bg-navy-900 hover:text-white aria-selected:border-brand-600 aria-selected:bg-brand-600 aria-selected:text-white md:min-h-40 md:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-xs font-bold tracking-widest text-brand-600 group-hover:text-brand-100 group-aria-selected:text-white/80">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <svg class="size-7 shrink-0 text-navy-900 group-hover:text-white group-aria-selected:text-white md:size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $category['icon'] }}" /></svg>
                    </div>
                    <h3 class="mt-4 text-sm font-bold uppercase leading-snug tracking-tight md:text-base">{{ $category['tab'] }}</h3>
                    <span class="absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-brand-600 transition-transform duration-300 group-hover:scale-x-100 group-aria-selected:scale-x-0"></span>
                </button>
            @endforeach
        </div>

        {{-- Layanan per klasifikasi --}}
        <div class="mt-12 flex flex-col gap-14 md:mt-16 md:gap-20">
            @foreach ($categories as $i => $category)
                <div role="tabpanel" id="panel-{{ $category['slug'] }}" aria-labelledby="tab-{{ $category['slug'] }}" data-service-panel="{{ $category['slug'] }}">
                    <div class="flex gap-5">
                        <span class="w-1.5 shrink-0 bg-brand-600" aria-hidden="true"></span>
                        <h3 class="text-2xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 md:text-3xl">{{ $category['title'] }}</h3>
                    </div>

                    <div class="mt-8 space-y-6">
                        @foreach ($category['services'] as $service)
                            @php $imageRight = $loop->even; @endphp
                            <a href="{{ route('layanan.detail', $service['slug']) }}" class="group relative isolate flex min-h-[26rem] overflow-hidden bg-navy-900 text-white md:min-h-72 {{ $imageRight ? 'md:justify-start' : 'md:justify-end' }}">
                                <img src="{{ asset($service['image']) }}" alt="" loading="lazy" class="absolute inset-0 -z-10 size-full object-cover transition-transform duration-700 group-hover:scale-105">

                                {{-- Panel teks: memudar ke gambar --}}
                                <div class="flex w-full flex-col justify-end bg-gradient-to-t from-navy-900 from-25% to-transparent px-6 pb-6 pt-48 md:w-3/5 md:justify-center md:py-10 {{ $imageRight ? 'md:bg-gradient-to-r md:pl-10 md:pr-24' : 'md:bg-gradient-to-l md:pl-24 md:pr-10' }} md:from-60%">
                                    <h4 class="text-xl font-bold leading-snug md:text-2xl">{{ $service['title'] }}</h4>
                                    <p class="mt-3 leading-relaxed text-stone-200">{{ $service['description'] }}</p>
                                    <span class="mt-5 inline-flex w-fit items-center gap-2 text-sm font-semibold uppercase tracking-widest text-brand-100 transition group-hover:gap-4 group-hover:text-white">Lihat Detail <span aria-hidden="true">&rarr;</span></span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Kembali ke pilihan kategori; muncul setelah kotak kategori tergulir keluar layar --}}
    <button type="button" data-services-top aria-label="Kembali ke pilihan kategori" tabindex="-1"
            class="pointer-events-none fixed bottom-6 left-1/2 z-40 flex size-12 -translate-x-1/2 translate-y-4 items-center justify-center rounded-full bg-brand-600 text-white opacity-0 shadow-lg transition duration-300 hover:bg-brand-700 data-[visible=true]:pointer-events-auto data-[visible=true]:translate-y-0 data-[visible=true]:opacity-100">
        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 14 6-6 6 6" /></svg>
    </button>

    <x-cta title="Siap bekerja sama dengan Amukti Bumi?" image="{{ asset('images/cta.jpg') }}" />
</x-layouts.app>
