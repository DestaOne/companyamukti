{{-- Props: title (wajib), description, image (URL latar), height (kelas tinggi), underNav (beri jarak bila navbar menimpa). Slot: tombol aksi --}}
@props([
    'title',
    'description' => null,
    'image' => null,
    'height' => 'min-h-[32rem] md:min-h-[40rem]',
    'underNav' => false,
])

<section {{ $attributes->class(['relative isolate flex items-center overflow-hidden bg-navy-900 text-white', $height, 'pt-16' => $underNav]) }}>
    @if ($image)
        <img src="{{ $image }}" alt="" class="absolute inset-0 -z-20 size-full object-cover">
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-900/90 via-navy-900/60 to-navy-900/20"></div>
    <x-web.wave class="absolute inset-x-0 bottom-0 h-12 text-white md:h-20" />

    <div class="mx-auto w-full max-w-6xl px-4 py-24 sm:px-6">
        <div class="w-fit max-w-4xl">
            <div class="flex gap-5 md:gap-6">
                <span class="w-1.5 shrink-0 bg-brand-600" aria-hidden="true"></span>
                <h1 data-hero-title class="text-4xl font-extrabold uppercase leading-tight tracking-tight sm:text-5xl md:text-6xl">
                    {{ $title }}
                </h1>
            </div>

            @if ($description)
                <p data-hero-description class="mt-6 text-lg leading-relaxed text-stone-200">{{ $description }}</p>
            @endif

            @if (! $slot->isEmpty())
                <div class="mt-10 flex flex-wrap gap-4">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </div>
</section>
