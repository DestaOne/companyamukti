{{-- Props: name (wajib), label, type, value, id (opsional; bawaan = name, isi bila ada beberapa input bernama sama). Atribut lain (required, placeholder, dll.) diteruskan ke <input> --}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => '', 'id' => null])
<div class="space-y-1">
    @if ($label)
        <label for="{{ $id ?? $name }}" class="block text-sm font-medium text-admin-muted">{{ $label }}</label>
    @endif
    <input type="{{ $type }}" id="{{ $id ?? $name }}" name="{{ $name }}" value="{{ $value }}"
           {{ $attributes->merge(['class' => 'block w-full border border-admin-line bg-white px-4 py-2.5 text-base text-navy-900 sm:text-sm focus:border-navy-900 focus:outline-none']) }}>
    @error($name)
        <p class="text-sm text-brand-700" role="alert">{{ $message }}</p>
    @enderror
</div>
