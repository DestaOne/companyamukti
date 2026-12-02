{{-- Props: name (wajib), label, value. Atribut lain diteruskan ke <textarea> --}}
@props(['name', 'label' => null, 'value' => ''])
<div class="space-y-1">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-admin-muted">{{ $label }}</label>
    @endif
    <textarea id="{{ $name }}" name="{{ $name }}" rows="4"
              {{ $attributes->merge(['class' => 'block w-full border border-admin-line bg-white px-4 py-2.5 text-base text-navy-900 sm:text-sm focus:border-navy-900 focus:outline-none']) }}>{{ $value }}</textarea>
    @error($name)
        <p class="text-sm text-brand-700" role="alert">{{ $message }}</p>
    @enderror
</div>
