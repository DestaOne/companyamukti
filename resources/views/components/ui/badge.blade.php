{{-- Props: variant (default|success|danger). Slot: teks label --}}
@props(['variant' => 'default'])
<span {{ $attributes->merge(['class' => 'inline-block px-2.5 py-0.5 text-xs font-semibold '.match ($variant) {
    'success' => 'bg-navy-900 text-white',
    'danger' => 'bg-brand-100 text-brand-700',
    default => 'bg-admin-line text-navy-900',
}]) }}>{{ $slot }}</span>
