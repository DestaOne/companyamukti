{{-- Props: href (halaman edit), label (nama bagian). Slot: tampilan bagian tersebut --}}
@props(['href', 'label'])
<a href="{{ $href }}" aria-label="Edit {{ $label }}" {{ $attributes->merge(['class' => 'admin-preview group/block relative block']) }}>
    {{ $slot }}
    <span class="pointer-events-none absolute inset-0 z-20 border-4 border-transparent transition group-hover/block:border-brand-600 group-focus-visible/block:border-brand-600" aria-hidden="true"></span>
    <span class="absolute right-2 top-20 sm:right-4 z-30 bg-brand-600 px-3 py-1.5 text-xs font-semibold uppercase tracking-widest text-white opacity-0 transition [@media(hover:none)]:opacity-100 group-hover/block:opacity-100 group-focus-visible/block:opacity-100">Edit {{ $label }}</span>
</a>
