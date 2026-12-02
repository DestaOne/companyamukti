{{-- Props: title, subtitle. Slot: isi. Named slot: action (link di pojok kanan atas) --}}
@props(['title' => null, 'subtitle' => null])
<section {{ $attributes->merge(['class' => 'border border-admin-line bg-admin-card p-4 sm:p-6']) }}>
    @if ($title)
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="font-semibold text-navy-900">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="text-xs text-admin-muted">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($action)
                {{ $action }}
            @endisset
        </div>
    @endif
    {{ $slot }}
</section>
