<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('company.name') }}</title>
    <meta name="description" content="@yield('description', config('company.footer_description'))">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph: judul, deskripsi, dan gambar pratinjau saat link dibagikan --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ config('company.name') }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="@yield('title') | {{ config('company.name') }}">
    <meta property="og:description" content="@yield('description', config('company.footer_description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', $brand['navbar_logo'])">

    <x-web.json-ld />
    <link rel="icon" href="{{ $brand['favicon'] }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-stone-800 antialiased">
    <x-web.navbar :transparent="$transparentNav ?? false" />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-web.footer />
</body>
</html>
