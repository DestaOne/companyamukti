{{-- Props: variant (primary|secondary|danger|light), href (jika diisi tampil sebagai link), type --}}
@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])
@php
    $classes = 'inline-flex items-center justify-center gap-2 px-6 py-3 text-xs font-semibold uppercase tracking-widest transition '.match ($variant) {
        'secondary' => 'border border-admin-line bg-admin-card text-navy-900 hover:bg-white',
        'danger' => 'bg-brand-700 text-white hover:bg-brand-600',
        'light' => 'bg-white text-navy-900 hover:bg-brand-50',
        default => 'bg-navy-900 text-white hover:bg-navy-700',
    };
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
