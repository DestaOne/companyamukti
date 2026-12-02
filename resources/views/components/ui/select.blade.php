{{-- Props: name (wajib), label, options (array value => teks), selected. Atribut lain diteruskan ke <select> --}}
@props(['name', 'label' => null, 'options' => [], 'selected' => null])
<div class="space-y-1">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-admin-muted">{{ $label }}</label>
    @endif
    <select id="{{ $name }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'block w-full border border-admin-line bg-white px-4 py-2.5 text-base text-navy-900 sm:text-sm focus:border-navy-900 focus:outline-none']) }}>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) $value === (string) $selected)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-sm text-brand-700" role="alert">{{ $message }}</p>
    @enderror
</div>
