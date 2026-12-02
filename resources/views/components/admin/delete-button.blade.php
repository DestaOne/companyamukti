{{-- Props: name (nama modal <x-ui.confirm-delete> yang dibuka), label, variant. Atribut lain diteruskan ke tombol --}}
@props(['name', 'label' => 'Hapus', 'variant' => 'danger'])
<x-ui.button :variant="$variant" x-data x-on:click="$dispatch('open-modal', '{{ $name }}')" {{ $attributes }}>{{ $label }}</x-ui.button>
