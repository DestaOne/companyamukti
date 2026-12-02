{{-- Props: type (navbar_logo|footer_logo, sesuai config/brand.php). Gambarnya diatur admin lewat menu Logo --}}
@props(['type' => 'navbar_logo'])
<img src="{{ $brand[$type] }}" alt="Amukti Bumi" {{ $attributes->class(['h-10 w-auto']) }}>
