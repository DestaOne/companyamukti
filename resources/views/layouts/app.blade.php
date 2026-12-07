<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') | Admin Amukti Bumi</title>
    <link rel="icon" href="{{ $brand['favicon'] }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh bg-admin-page font-sans text-navy-900 antialiased">
    <div class="flex min-h-svh flex-col md:flex-row">
        <x-admin.sidebar :menu="$adminMenu" />


        {{-- Konten --}}
        <div class="admin-content min-w-0 flex-1 p-4 md:p-8">
            {{-- Header menempel di atas saat halaman di-scroll; margin negatif agar selebar area konten --}}
            <header class="sticky top-0 z-40 -mx-4 -mt-4 mb-6 flex items-center justify-between gap-4 bg-admin-page px-4 py-4 md:-mx-8 md:-mt-8 md:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <x-admin.menu-toggle />
                    <h1 class="truncate text-xl font-semibold text-navy-900 sm:text-2xl md:text-3xl">@yield('heading', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <x-admin.notification-bell :count="$notificationCount" :notifications="$notifications" :href="route('admin.activities.index')" :messages-href="route('admin.messages.index')" />
                    <x-admin.avatar :initials="auth()->user()->initials" size="size-11" role="img" aria-label="Akun admin" />
                </div>
            </header>

            <x-ui.flash-message />

            @yield('content')
        </div>
    </div>
</body>
</html>
