{{-- Props: href (tujuan kembali). Slot: teks, default "Kembali" --}}
@props(['href'])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'mb-6 inline-flex items-center gap-3 text-sm font-semibold uppercase tracking-widest text-navy-900 transition hover:gap-4 hover:text-brand-700']) }}>
    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
    {{ $slot->isEmpty() ? 'Kembali' : $slot }}
</a>
