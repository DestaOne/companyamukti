{{-- Tanpa props. Popup status di tengah layar untuk session 'flash' (dibuat FlashHelper di controller: type, title, message), atau error validasi. Dipanggil sekali di layout --}}
@php
    $flash = session('flash') ?? ($errors->any() ? ['type' => 'error', 'title' => 'Gagal', 'message' => 'Periksa kembali isian Anda.'] : null);
@endphp
@if ($flash)
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)"
         x-show="show" x-cloak x-transition.opacity.duration.200ms
         x-on:keydown.escape.window="show = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4" role="alertdialog" aria-modal="true" aria-labelledby="flash-title">
        <div class="absolute inset-0 bg-navy-900/60" x-on:click="show = false"></div>

        <div class="relative w-full max-w-sm border border-admin-line bg-admin-card px-8 py-10 text-center">
            @if ($flash['type'] === 'success')
                <svg class="animate-pop mx-auto size-24 text-success" viewBox="0 0 52 52" fill="none" aria-hidden="true">
                    <circle cx="26" cy="26" r="24" stroke="currentColor" stroke-width="3"/>
                    <path d="M14 27l8 8 16-17" pathLength="1" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"
                          class="animate-draw [stroke-dasharray:1] [stroke-dashoffset:1] motion-reduce:[stroke-dashoffset:0]"/>
                </svg>
                <h2 id="flash-title" class="mt-6 text-xl font-semibold text-navy-900">{{ $flash['title'] }}</h2>
            @else
                <svg class="animate-pop mx-auto size-24 text-brand-600" viewBox="0 0 52 52" fill="none" aria-hidden="true">
                    <circle cx="26" cy="26" r="24" stroke="currentColor" stroke-width="3"/>
                    <path d="M17 17l18 18" pathLength="1" stroke="currentColor" stroke-width="4" stroke-linecap="round"
                          class="animate-draw [stroke-dasharray:1] [stroke-dashoffset:1] motion-reduce:[stroke-dashoffset:0]"/>
                    <path d="M35 17L17 35" pathLength="1" stroke="currentColor" stroke-width="4" stroke-linecap="round"
                          class="animate-draw [stroke-dasharray:1] [stroke-dashoffset:1] [animation-delay:0.6s] motion-reduce:[stroke-dashoffset:0]"/>
                </svg>
                <h2 id="flash-title" class="mt-6 text-xl font-semibold text-navy-900">{{ $flash['title'] }}</h2>
            @endif

            <p class="mt-2 text-sm text-admin-muted">{{ $flash['message'] }}</p>
            <x-ui.button class="mt-6" x-on:click="show = false">Tutup</x-ui.button>
        </div>
    </div>
@endif
