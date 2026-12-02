{{-- Props: menu (grup menu admin dari view composer, tiap grup berisi label dan items). Di layar kecil menjadi drawer yang dibuka <x-admin.menu-toggle> lewat event toggle-sidebar --}}
@props(["menu"])
<div x-data="{ open: false }" x-on:toggle-sidebar.window="open = !open" x-on:keydown.escape.window="open = false" class="md:contents">
    <div x-show="open" x-cloak x-transition.opacity x-on:click="open = false" class="fixed inset-0 z-40 bg-navy-900/60 md:hidden" aria-hidden="true"></div>
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col gap-4 overflow-y-auto bg-navy-900 py-6 transition-transform duration-200 md:sticky md:top-0 md:z-auto md:h-svh md:w-64 md:max-w-none md:shrink-0 md:translate-x-0 md:overflow-visible"
           :class="{ 'translate-x-0!': open }">
        <a href="{{ route('admin.dashboard') }}" class="mb-2 flex items-center gap-3 px-6 md:mb-6">
            <span class="flex h-11 items-center bg-white px-2.5"><x-ui.logo class="h-7 w-auto" /></span>
            <span class="text-sm font-semibold uppercase tracking-[0.2em] text-white">Admin</span>
        </a>

        <nav class="flex flex-1 flex-col gap-1" aria-label="Menu admin">
            <x-admin.nav-item :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="M3.75 13.5 14.25 2.25 12 10.5h8.25L9.75 21.75 12 13.5H3.75Z">Dashboard</x-admin.nav-item>
            @foreach ($menu as $group)
                <p class="px-6 pb-1 pt-5 text-xs font-semibold uppercase tracking-widest text-white/40">{{ $group['label'] }}</p>
                @foreach ($group['items'] as $item)
                    <x-admin.nav-item :href="$item['url']" :active="$item['active']" :icon="$item['icon']" :dot="$item['dot']">{{ $item['label'] }}</x-admin.nav-item>
                @endforeach
            @endforeach
        </nav>

        <div class="mt-auto flex flex-col gap-1 border-t border-white/10 pt-3">
            <x-admin.nav-item :href="route('home')" target="_blank" rel="noopener" icon="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2.2-2.4 3.4-5.4 3.4-9S14.2 5.4 12 3m0 18c-2.2-2.4-3.4-5.4-3.4-9S9.8 5.4 12 3m-8.6 9h17.2">Lihat Website</x-admin.nav-item>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-admin.nav-item icon="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9">Keluar</x-admin.nav-item>
            </form>
        </div>
    </aside>
</div>
