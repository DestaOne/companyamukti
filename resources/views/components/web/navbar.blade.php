{{-- Props: transparent (navbar tembus pandang di atas hero) --}}
@props(['transparent' => false])

@php
    $links = [
        ['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Layanan', 'href' => route('layanan'), 'active' => request()->routeIs('layanan*')],
        ['label' => 'Tentang', 'href' => route('tentang'), 'active' => request()->routeIs('tentang')],
        ['label' => 'Galeri', 'href' => route('galeri'), 'active' => request()->routeIs('galeri')],
    ];
@endphp

<header class="group {{ $transparent ? 'fixed inset-x-0' : 'sticky' }} top-0 z-50 border-b border-stone-200 bg-white transition-colors duration-300 data-[state=top]:border-transparent data-[state=top]:bg-transparent"
        data-navbar data-state="{{ $transparent ? 'top' : 'scrolled' }}" @if ($transparent) data-navbar-transparent @endif>
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" aria-label="Amukti Bumi, ke beranda">
            <x-ui.logo class="h-11 transition duration-300 group-data-[state=top]:brightness-0 group-data-[state=top]:invert" />
        </a>

        <div class="hidden items-center gap-8 md:flex">
            <ul class="flex items-center gap-8">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['href'] }}"
                           @if ($link['active']) aria-current="page" @endif
                           class="relative inline-block py-2 text-xs font-semibold uppercase tracking-widest text-stone-900 transition-colors group-data-[state=top]:text-white after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:origin-left after:bg-brand-600 after:transition-transform after:duration-300 hover:after:scale-x-100 {{ $link['active'] ? 'after:scale-x-100' : 'after:scale-x-0' }}">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('tentang') }}#kontak" class="bg-brand-600 px-6 py-2.5 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-brand-700">
                Hubungi Kami
            </a>
        </div>

        <button type="button" class="inline-flex size-10 items-center justify-center text-stone-700 group-data-[state=top]:text-white md:hidden"
                aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>
    </nav>

    <div id="mobile-menu" class="hidden border-t border-stone-200 bg-white md:hidden" data-menu>
        <ul class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-3 text-sm font-medium sm:px-6">
            @foreach ($links as $link)
                <li>
                    <a href="{{ $link['href'] }}" class="block border-l-2 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-stone-900 hover:border-brand-600 {{ $link['active'] ? 'border-brand-600' : 'border-transparent' }}">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
            <li class="pt-2">
                <a href="{{ route('tentang') }}#kontak" class="block bg-brand-600 px-6 py-3 text-center text-xs font-semibold uppercase tracking-widest text-white hover:bg-brand-700">Hubungi Kami</a>
            </li>
        </ul>
    </div>
</header>
