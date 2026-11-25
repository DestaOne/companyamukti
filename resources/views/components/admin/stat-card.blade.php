{{-- Props: label, value. Slot: ikon (svg) --}}
@props(['label', 'value'])
<div class="flex items-center justify-between border border-admin-line bg-admin-card p-6">
    <div>
        <p class="text-sm text-admin-muted">{{ $label }}</p>
        <p class="mt-1 text-5xl font-semibold text-navy-900">{{ $value }}</p>
    </div>
    <span class="flex size-14 items-center justify-center bg-navy-900 text-white">
        {{ $slot }}
    </span>
</div>
