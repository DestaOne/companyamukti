{{-- Props: title, image (URL), paragraphs (daftar teks). Bagian "Latar Belakang" halaman Tentang, dipakai halaman publik dan pratinjau admin --}}
@props(['title', 'image', 'paragraphs' => []])
<div {{ $attributes->class(['grid gap-10 md:grid-cols-2 md:gap-16']) }}>
    <div class="relative">
        <span class="absolute -bottom-4 -right-4 -z-10 size-28 bg-brand-100 md:-bottom-6 md:-right-6 md:size-36" aria-hidden="true"></span>
        <img src="{{ $image }}" alt="Toko Amukti Bumi" loading="lazy"
             class="aspect-[4/3] w-full object-cover md:aspect-auto md:h-full md:min-h-96">
    </div>

    <div class="flex flex-col justify-center py-2">
        <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">01 &middot; Siapa Kami</p>
        <div class="mt-4 flex gap-5">
            <span class="w-1.5 shrink-0 bg-brand-600" aria-hidden="true"></span>
            <h2 class="text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">{{ $title }}</h2>
        </div>
        <div class="mt-8 space-y-5 text-lg leading-relaxed text-stone-600">
            @foreach ($paragraphs as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </div>
</div>
