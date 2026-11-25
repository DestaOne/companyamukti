@php
    $company = config('company');

    $missions = [
        'Menyediakan beragam produk kebutuhan dalam satu tempat dengan pilihan yang lengkap.',
        'Menjaga kualitas produk dan kejujuran dalam setiap transaksi.',
        'Memberikan layanan yang ramah, cepat, dan praktis bagi setiap pelanggan.',
        'Membangun hubungan jangka panjang yang saling menguntungkan dengan pelanggan dan mitra.',
    ];

    $contacts = [
        ['label' => 'Alamat', 'value' => $company['address'], 'href' => 'https://www.google.com/maps/search/?api=1&query='.urlencode($company['address']), 'icon' => 'M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z'],
        ['label' => 'Email', 'value' => $company['email'], 'href' => 'mailto:'.$company['email'], 'icon' => 'M3 6h18v12H3V6Zm0 0 9 7 9-7'],
        ['label' => 'Telepon', 'value' => $company['phone'], 'href' => 'tel:'.$company['phone_href'], 'icon' => 'M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2Z'],
    ];
@endphp

<x-layouts.app title="Tentang" transparent-nav>
    <x-hero
        height="min-h-svh"
        under-nav
        title="Mitra Tepercaya untuk Beragam Kebutuhan Anda"
        description="Amukti Bumi adalah perusahaan perdagangan eceran di Jimbaran, Badung, yang menghadirkan beragam produk, dari kebutuhan sehari-hari hingga peralatan khusus. Kenali lebih dekat siapa kami, apa yang kami tawarkan, dan bagaimana kami dapat membantu Anda."
        image="{{ asset('images/hero-about.jpg') }}" />

    {{-- Latar belakang --}}
    <section id="latar-belakang" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
        <div class="grid gap-10 md:grid-cols-2 md:gap-16">
            <div class="relative">
                <span class="absolute -bottom-4 -right-4 -z-10 size-28 bg-brand-100 md:-bottom-6 md:-right-6 md:size-36" aria-hidden="true"></span>
                <img src="{{ asset('images/about-background.jpg') }}" alt="Toko Amukti Bumi" loading="lazy"
                     class="aspect-[4/3] w-full object-cover md:aspect-auto md:h-full md:min-h-96">
            </div>

            <div class="flex flex-col justify-center py-2">
                <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">01 &middot; Siapa Kami</p>
                <div class="mt-4 flex gap-5">
                    <span class="w-1.5 shrink-0 bg-brand-600" aria-hidden="true"></span>
                    <h2 class="text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">Latar Belakang</h2>
                </div>
                <div class="mt-8 space-y-5 text-lg leading-relaxed text-stone-600">
                    <p>
                        Amukti Bumi adalah perusahaan yang bergerak di bidang perdagangan eceran, berlokasi di Jimbaran,
                        Kuta Selatan, Badung. Kami hadir untuk memudahkan masyarakat memenuhi beragam kebutuhan sehari-hari
                        maupun kebutuhan khusus dari satu tempat.
                    </p>
                    <p>
                        Cakupan usaha kami luas, mulai dari makanan dan minuman, pakaian, furnitur, hingga komputer,
                        perlengkapan rumah tangga, dan peralatan khusus lainnya.
                    </p>
                    <p>
                        Kami berkomitmen menghadirkan produk yang dipilih dengan cermat dan pelayanan yang jujur,
                        agar setiap pelanggan merasa terbantu.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & misi --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
        <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">02 &middot; Arah Kami</p>
        <div class="mt-6 grid gap-12 md:grid-cols-2 md:gap-16">
            <div>
                <h2 class="text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">Visi</h2>
                <span class="mt-6 block h-14 text-7xl font-extrabold leading-none text-brand-100" aria-hidden="true">&ldquo;</span>
                <p class="text-lg leading-relaxed text-stone-600">
                    Menjadi mitra tepercaya masyarakat dalam memenuhi beragam kebutuhan melalui produk yang lengkap dan berkualitas.
                </p>
            </div>

            <div>
                <h2 class="text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">Misi</h2>
                <ol class="mt-8 space-y-4 text-lg leading-relaxed text-stone-600">
                    @foreach ($missions as $i => $mission)
                        <li class="flex gap-4">
                            <span class="font-semibold text-brand-600">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Kontak --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:pb-28 md:pt-24">
        <div id="kontak" class="grid scroll-mt-[133px] gap-12 md:grid-cols-2 md:gap-16">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">03 &middot; Terhubung</p>
                <h2 class="mt-4 text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">Hubungi Kami</h2>
                <p class="mt-6 text-lg leading-relaxed text-stone-600">
                    Hubungi kami atau kunjungi lokasi kami. Kami siap membantu kebutuhan Anda.
                </p>

                <ul class="mt-10 divide-y divide-stone-200 border-y border-stone-200">
                    @foreach ($contacts as $contact)
                        <li>
                            <a href="{{ $contact['href'] }}" @if ($loop->first) target="_blank" rel="noopener" @endif
                               class="group flex gap-5 py-6 transition hover:bg-stone-50">
                                <svg class="mt-0.5 size-7 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" aria-hidden="true"><path d="{{ $contact['icon'] }}" /></svg>
                                <div>
                                    <h3 class="text-xs font-semibold uppercase tracking-widest text-stone-500">{{ $contact['label'] }}</h3>
                                    <p class="mt-1 break-words font-medium text-navy-900 group-hover:text-brand-700">{{ $contact['value'] }}</p>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="border border-stone-200 p-6 sm:p-8">
                <h3 class="text-xl font-bold uppercase tracking-tight text-navy-900">Kirim Pesan</h3>

                @if (session('contact_sent'))
                    <p role="status" class="mt-6 border-l-4 border-brand-600 bg-brand-50 p-4 text-sm text-navy-900">{{ session('contact_sent') }}</p>
                @endif

                <form method="POST" action="{{ route('kontak.kirim') }}" class="mt-6 space-y-5" novalidate>
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach ([
                            ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'autocomplete' => 'name'],
                            ['name' => 'phone', 'label' => 'No. Telp / WhatsApp', 'type' => 'tel', 'autocomplete' => 'tel'],
                        ] as $field)
                            <div>
                                <label for="{{ $field['name'] }}" class="block text-xs font-semibold uppercase tracking-widest text-stone-500">{{ $field['label'] }}</label>
                                <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}" autocomplete="{{ $field['autocomplete'] }}"
                                       value="{{ old($field['name']) }}" required
                                       class="mt-2 w-full border px-4 py-3 text-navy-900 outline-none focus:border-brand-600 {{ $errors->has($field['name']) ? 'border-brand-600' : 'border-stone-300' }}">
                                @error($field['name'])<p class="mt-1 text-sm text-brand-700">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>

                    @foreach ([
                        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email'],
                        ['name' => 'subject', 'label' => 'Subjek', 'type' => 'text', 'autocomplete' => 'off'],
                    ] as $field)
                        <div>
                            <label for="{{ $field['name'] }}" class="block text-xs font-semibold uppercase tracking-widest text-stone-500">{{ $field['label'] }}</label>
                            <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}" autocomplete="{{ $field['autocomplete'] }}"
                                   value="{{ old($field['name']) }}" required
                                   class="mt-2 w-full border px-4 py-3 text-navy-900 outline-none focus:border-brand-600 {{ $errors->has($field['name']) ? 'border-brand-600' : 'border-stone-300' }}">
                            @error($field['name'])<p class="mt-1 text-sm text-brand-700">{{ $message }}</p>@enderror
                        </div>
                    @endforeach

                    <div>
                        <label for="message" class="block text-xs font-semibold uppercase tracking-widest text-stone-500">Pesan</label>
                        <textarea id="message" name="message" rows="5" required
                                  class="mt-2 w-full border px-4 py-3 text-navy-900 outline-none focus:border-brand-600 {{ $errors->has('message') ? 'border-brand-600' : 'border-stone-300' }}">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-sm text-brand-700">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="bg-brand-600 px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-white transition hover:bg-brand-700">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <x-cta title="Siap bekerja sama dengan Amukti Bumi?" image="{{ asset('images/cta.jpg') }}" />
</x-layouts.app>
