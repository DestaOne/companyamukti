{{-- Props: title (wajib), description --}}
@props(['title', 'description' => null])

<div {{ $attributes->class(['px-4 text-center']) }}>
    <h2 class="text-4xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 md:text-5xl">{{ $title }}</h2>
    <span class="mx-auto mt-5 block h-1.5 w-16 bg-brand-600" aria-hidden="true"></span>

    @if ($description)
        <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-stone-600">{{ $description }}</p>
    @endif
</div>
