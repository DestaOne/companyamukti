{{-- Props: count (jumlah notifikasi belum dibaca, 0 = tanpa penanda), notifications (daftar item title/meta/url, terbaru dulu), href (halaman semua aktivitas), messagesHref (halaman semua pesan). Klik lonceng membuka daftar; 5 item terlihat, sisanya di-scroll --}}
@props(['count' => 0, 'notifications' => [], 'href' => '#', 'messagesHref' => '#'])
<div class="relative" x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape.window="open = false">
    <button type="button" x-on:click="open = ! open" aria-haspopup="true" :aria-expanded="open"
            aria-label="Notifikasi{{ $count > 0 ? ', '.$count.' belum dibaca' : '' }}"
            {{ $attributes->merge(['class' => 'relative flex size-11 shrink-0 items-center justify-center text-navy-900 transition hover:bg-navy-900/10']) }}>
        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
        @if ($count > 0)
            <span data-notif-count class="absolute right-1.5 top-1.5 flex min-w-4 items-center justify-center rounded-full bg-brand-600 px-1 text-[10px] font-bold leading-4 text-white">{{ $count > 9 ? '9+' : $count }}</span>
        @endif
    </button>

    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
         class="absolute right-0 top-full z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] border border-admin-line bg-white shadow-lg" role="menu">
        <p class="border-b border-admin-line px-4 py-3 text-sm font-semibold text-black">Notifikasi</p>

        {{-- Tinggi 5 item (h-16 x 5); item ke-6 dst. dilihat dengan scroll --}}
        <ul class="max-h-80 overflow-y-auto [scrollbar-color:var(--color-admin-line)_transparent] [scrollbar-width:thin]">
            @forelse ($notifications as $notification)
                <li class="border-b border-admin-line last:border-b-0">
                    <a href="{{ $notification['url'] }}" class="block h-16 px-4 py-2.5 transition hover:bg-admin-page">
                        <span class="block truncate text-sm font-semibold text-black" title="{{ $notification['title'] }}">{{ $notification['title'] }}</span>
                        <span class="mt-1 block truncate text-xs text-admin-muted">{{ $notification['meta'] }}</span>
                    </a>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-sm text-admin-muted">Tidak ada notifikasi baru.</li>
            @endforelse
        </ul>

        <div class="grid grid-cols-2 divide-x divide-admin-line border-t border-admin-line text-center text-xs font-semibold uppercase tracking-widest text-black">
            <a href="{{ $href }}" class="px-2 py-3 transition hover:bg-admin-page">Semua aktivitas</a>
            <a href="{{ $messagesHref }}" class="px-2 py-3 transition hover:bg-admin-page">Semua pesan</a>
        </div>
    </div>
</div>
