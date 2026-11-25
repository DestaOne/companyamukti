{{-- Props: icon (path svg), active, dot (titik merah penanda ada yang baru), href (kosong = tombol submit, untuk form logout). Slot: label --}}
@props(['icon', 'active' => false, 'dot' => false, 'href' => null])
@php
    $classes = 'flex w-full items-center gap-3 px-4 py-3 md:px-6 text-xs font-semibold uppercase tracking-widest transition '
        .($active ? 'bg-brand-600 text-white' : 'text-admin-nav hover:bg-white/10 hover:text-white');
@endphp
@if ($href)
    <a href="{{ $href }}" @if ($active) aria-current="page" @endif {{ $attributes->merge(['class' => $classes]) }}>
        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
        {{ $slot }}
        @if ($dot)
            <span data-notif-dot class="ml-auto size-2.5 rounded-full bg-brand-600 ring-2 ring-white/70" aria-label="Ada aktivitas baru"></span>
        @endif
    </a>
@else
    <button type="submit" {{ $attributes->merge(['class' => $classes]) }}>
        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
        {{ $slot }}
    </button>
@endif
