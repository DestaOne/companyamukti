{{-- Props: title, items (daftar misi). Kolom "Misi" halaman Tentang --}}
@props(['title', 'items' => []])
<div {{ $attributes }}>
    <h2 class="text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">{{ $title }}</h2>
    <ol class="mt-8 space-y-4 text-lg leading-relaxed text-stone-600">
        @foreach ($items as $i => $item)
            <li class="flex gap-4">
                <span class="font-semibold text-brand-600">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <span>{{ $item }}</span>
            </li>
        @endforeach
    </ol>
</div>
