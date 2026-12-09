{{-- Props: modal (nama modal yang dibuka), label (teks untuk pembaca layar), variant (light|danger). Slot: ikon svg --}}
@props(['modal', 'label', 'variant' => 'light'])

<button type="button" x-data x-on:click="$dispatch('open-modal', @js($modal))" aria-label="{{ $label }}"
        {{ $attributes->class([
            'flex size-9 items-center justify-center transition',
            'bg-white text-navy-900 hover:bg-navy-900 hover:text-white' => $variant === 'light',
            'bg-brand-700 text-white hover:bg-brand-600' => $variant === 'danger',
        ]) }}>
    {{ $slot }}
</button>
