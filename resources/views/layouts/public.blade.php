@props(['title' => null, 'transparentNav' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | ' : '' }}Amukti Bumi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/favicon.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-stone-800 antialiased">
    <x-navbar :transparent="$transparentNav" />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
