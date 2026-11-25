{{-- Props: section (HomeSection untuk CTA), key (kunci bagian yang diedit saat diklik) --}}
@props(['section', 'key'])
<x-admin.preview-block :href="route('admin.home-sections.edit', $key)" label="Ajakan" class="isolate flex min-h-80 items-center overflow-hidden bg-navy-900 text-white">
    <img src="{{ $section->image_url }}" alt="" class="absolute inset-0 -z-20 size-full object-cover">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-700 via-brand-700/85 to-brand-600/20"></div>
    <div class="mx-auto w-full max-w-6xl px-4 pb-16 pt-16 text-center sm:px-6">
        <h2 class="mx-auto max-w-2xl text-3xl font-extrabold uppercase leading-tight tracking-tight sm:text-4xl">{{ $section->title }}</h2>
        <span class="mt-8 inline-block bg-white px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-brand-700">{{ $section->button_text }}</span>
    </div>
</x-admin.preview-block>
