{{-- Props: name (nama modal <x-ui.confirm-delete> yang dibuka), label. Atribut lain diteruskan ke tombol --}}
@props(['name', 'label' => 'Hapus'])
<x-ui.button variant="danger" x-data x-on:click="$dispatch('open-modal', '{{ $name }}')" {{ $attributes }}>{{ $label }}</x-ui.button>
