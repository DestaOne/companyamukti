{{-- Props: name (wajib; dibuka lewat $dispatch('open-modal', 'name')), title. Slot: isi modal --}}
@props(['name', 'title' => null])
<div x-data="{ open: false }"
     x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
     x-on:close-modal.window="open = false"
     x-on:keydown.escape.window="open = false"
     x-show="open" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-navy-900/70" x-on:click="open = false"></div>
    <div class="relative max-h-[90svh] w-full max-w-md overflow-y-auto border border-admin-line bg-admin-card p-6">
        @if ($title)
            <h2 class="font-semibold text-navy-900">{{ $title }}</h2>
        @endif
        <div class="mt-3">{{ $slot }}</div>
    </div>
</div>
