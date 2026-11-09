@props(['title' => 'Dashboard', 'heading' => null])
@php
    $menu = [
        ['route' => 'dashboard', 'section' => null, 'label' => 'Dashboard', 'icon' => 'M3.75 13.5 14.25 2.25 12 10.5h8.25L9.75 21.75 12 13.5H3.75Z'],
        ['route' => 'dashboard.section', 'section' => 'home', 'label' => 'Home', 'icon' => 'M2.25 12 11.2 3.05a1.13 1.13 0 0 1 1.6 0L21.75 12M4.5 9.75V19.9c0 .62.5 1.1 1.13 1.1H9.75v-4.88c0-.62.5-1.12 1.13-1.12h2.25c.62 0 1.12.5 1.12 1.13V21h4.13c.62 0 1.12-.5 1.12-1.13V9.75M8.25 21h8.25'],
        ['route' => 'dashboard.section', 'section' => 'layanan', 'label' => 'Layanan', 'icon' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25a2.25 2.25 0 0 1-2.25-2.25v-2.25Z'],
        ['route' => 'dashboard.section', 'section' => 'tentang', 'label' => 'Tentang', 'icon' => 'm11.25 11.25.04-.02a.75.75 0 0 1 1.06.85l-.7 2.8a.75.75 0 0 0 1.06.85l.04-.02M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.01'],
        ['route' => 'dashboard.section', 'section' => 'galeri', 'label' => 'Galeri', 'icon' => 'm2.25 15.75 5.16-5.16a2.25 2.25 0 0 1 3.18 0l5.16 5.16m-1.5-1.5 1.41-1.41a2.25 2.25 0 0 1 3.18 0l2.25 2.25M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75a1.5 1.5 0 0 0-1.5 1.5v15A1.5 1.5 0 0 0 3.75 21Zm10.5-11.25h.01v.01h-.01V9.75Z'],
    ];
    $user = auth()->user();
    $initials = collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Admin Amukti Bumi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/favicon.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh bg-navy-900 [color-scheme:dark] font-sans text-stone-200 antialiased">
    <div class="flex min-h-svh flex-col md:flex-row">
        {{-- Sidebar --}}
        <aside class="flex shrink-0 flex-col gap-4 border-b border-white/10 bg-[#1a2c3d] p-4 md:sticky md:top-0 md:h-svh md:w-64 md:border-b-0 md:border-r md:p-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 md:mb-6">
                <span class="flex h-11 items-center rounded-xl bg-white px-2.5"><x-logo class="h-7 w-auto" /></span>
                <span class="text-sm font-semibold uppercase tracking-[0.2em] text-white">Admin</span>
            </a>

            <nav class="flex gap-1 overflow-x-auto [scrollbar-width:none] md:flex-1 md:flex-col" aria-label="Menu admin">
                @foreach ($menu as $item)
                    @php $active = $item['section'] ? request()->route('section') === $item['section'] : request()->routeIs('dashboard'); @endphp
                    <a href="{{ $item['section'] ? route($item['route'], $item['section']) : route($item['route']) }}" @if ($active) aria-current="page" @endif
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ $active ? 'bg-white/10 text-white' : 'text-stone-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm text-stone-400 transition hover:bg-white/5 hover:text-white">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                    Keluar
                </button>
            </form>
        </aside>

        {{-- Konten --}}
        <div class="min-w-0 flex-1 p-4 md:p-8">
            <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl font-semibold text-white md:text-3xl">{{ $heading ?? $title }}</h1>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="rounded-xl border border-white/10 px-4 py-2.5 text-sm text-stone-300 transition hover:bg-white/5 hover:text-white">Lihat Website ↗</a>
                    <div class="flex items-center gap-3 rounded-xl border border-white/10 py-1.5 pl-1.5 pr-4">
                        <span class="flex size-9 items-center justify-center rounded-lg bg-brand-600 text-sm font-semibold text-white">{{ $initials }}</span>
                        <span class="hidden text-sm text-white sm:block">{{ $user->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="md:hidden">
                        @csrf
                        <button type="submit" class="rounded-xl border border-white/10 px-4 py-2.5 text-sm text-stone-300 hover:text-white">Keluar</button>
                    </form>
                </div>
            </header>

            {{ $slot }}
        </div>
    </div>
</body>
</html>
