<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Admin Amukti Bumi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/favicon.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh bg-admin-page font-sans text-navy-900 antialiased">
    <div class="flex min-h-svh flex-col md:flex-row">
        {{-- Sidebar --}}
        <aside class="flex shrink-0 flex-col gap-4 border-b border-navy-900 bg-navy-900 p-4 md:sticky md:top-0 md:h-svh md:w-64 md:border-b-0 md:px-0 md:py-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 md:mb-6 md:px-6">
                <span class="flex h-11 items-center bg-white px-2.5"><x-ui.logo class="h-7 w-auto" /></span>
                <span class="text-sm font-semibold uppercase tracking-[0.2em] text-white">Admin</span>
            </a>

            <nav class="flex gap-1 overflow-x-auto [scrollbar-width:none] md:flex-1 md:flex-col" aria-label="Menu admin">
                <x-admin.nav-item :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="M3.75 13.5 14.25 2.25 12 10.5h8.25L9.75 21.75 12 13.5H3.75Z">Dashboard</x-admin.nav-item>
                @foreach ($adminMenu as $group)
                    <p class="hidden px-4 pb-1 pt-5 text-xs md:px-6 font-semibold uppercase tracking-widest text-white/40 md:block">{{ $group['label'] }}</p>
                    @foreach ($group['items'] as $item)
                        <x-admin.nav-item :href="$item['url']" :active="$item['active']" :icon="$item['icon']" :dot="$item['dot']">{{ $item['label'] }}</x-admin.nav-item>
                    @endforeach
                @endforeach
            </nav>

            <div class="flex gap-1 border-t border-white/10 pt-3 md:mt-auto md:flex-col">
                <x-admin.nav-item :href="route('home')" target="_blank" rel="noopener" icon="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2.2-2.4 3.4-5.4 3.4-9S14.2 5.4 12 3m0 18c-2.2-2.4-3.4-5.4-3.4-9S9.8 5.4 12 3m-8.6 9h17.2">Lihat Website</x-admin.nav-item>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-admin.nav-item icon="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9">Keluar</x-admin.nav-item>
                </form>
            </div>
        </aside>

        {{-- Konten --}}
        <div class="admin-content min-w-0 flex-1 p-4 md:p-8">
            {{-- Header menempel di atas saat halaman di-scroll; margin negatif agar selebar area konten --}}
            <header class="sticky top-0 z-40 -mx-4 -mt-4 mb-6 flex items-center justify-between gap-4 bg-admin-page px-4 py-4 md:-mx-8 md:-mt-8 md:px-8">
                <h1 class="text-2xl font-semibold text-navy-900 md:text-3xl">@yield('heading', 'Dashboard')</h1>
                <div class="flex items-center gap-3">
                    <x-admin.notification-bell :count="$unreadActivities" :notifications="$notifications" :href="route('admin.activities.index')" />
                    <x-admin.avatar :initials="auth()->user()->initials" size="size-11" role="img" aria-label="Akun admin" />
                </div>
            </header>

            <x-ui.flash-message />

            @yield('content')
        </div>
    </div>
</body>
</html>
