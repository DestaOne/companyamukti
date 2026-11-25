{{-- Props: title, text. Kolom "Visi" halaman Tentang --}}
@props(['title', 'text'])
<div {{ $attributes }}>
    <h2 class="text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">{{ $title }}</h2>
    <span class="mt-6 block h-14 text-7xl font-extrabold leading-none text-brand-100" aria-hidden="true">&ldquo;</span>
    <p class="text-lg leading-relaxed text-stone-600">{{ $text }}</p>
</div>
