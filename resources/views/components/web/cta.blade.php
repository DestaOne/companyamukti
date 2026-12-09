{{-- Props: title (wajib), image (URL latar), label (teks tombol), href (tujuan tombol) --}}
@props([
    'title',
    'image' => null,
    'label' => 'Hubungi Kami',
    'href' => route('tentang').'#kontak',
])

<section {{ $attributes->class(['relative isolate flex min-h-80 items-center overflow-hidden bg-navy-900 text-white']) }}>
    @if ($image)
        <img src="{{ $image }}" alt="" loading="lazy" class="absolute inset-0 -z-20 size-full object-cover">
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-700 via-brand-700/85 to-brand-600/20"></div>

    <div class="mx-auto w-full max-w-6xl px-4 pb-24 pt-16 text-center sm:px-6 md:pb-28">
        <h2 class="mx-auto max-w-2xl text-3xl font-extrabold uppercase leading-tight tracking-tight sm:text-4xl">{{ $title }}</h2>
        <a href="{{ $href }}" class="mt-8 inline-block bg-white px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-brand-700 transition hover:bg-navy-900 hover:text-white">
            {{ $label }}
        </a>
    </div>
</section>
