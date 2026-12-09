{{-- Props: variant (fill|lines), flip (dibalik vertikal) --}}
@props(['variant' => 'fill', 'flip' => false])

{{-- Ombak dekoratif. Warna mengikuti `currentColor`, atur lewat class text-* --}}
<svg {{ $attributes->class(['pointer-events-none w-full', 'rotate-180' => $flip]) }} viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
    @if ($variant === 'lines')
        @foreach ([0, 22, 44] as $offset)
            <path d="M0,{{ 40 + $offset }} C240,{{ 88 + $offset }} 480,{{ -8 + $offset }} 720,{{ 40 + $offset }} S1200,{{ 88 + $offset }} 1440,{{ 40 + $offset }}"
                  fill="none" stroke="currentColor" stroke-width="2" vector-effect="non-scaling-stroke" />
        @endforeach
    @else
        <path d="M0,64 C240,112 480,16 720,64 S1200,112 1440,64 L1440,120 L0,120 Z" fill="currentColor" />
    @endif
</svg>
