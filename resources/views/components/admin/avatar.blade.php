{{-- Props: initials, size (kelas ukuran Tailwind, default size-10) --}}
@props(['initials', 'size' => 'size-10'])
<span {{ $attributes->merge(['class' => "flex {$size} shrink-0 items-center justify-center rounded-full bg-navy-900 text-sm font-semibold text-white"]) }}>{{ $initials }}</span>
