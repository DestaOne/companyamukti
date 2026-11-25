<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Amukti Bumi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/favicon.jpg') }}">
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
