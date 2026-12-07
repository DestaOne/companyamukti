<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | Amukti Bumi</title>
    <link rel="icon" href="{{ $brand['favicon'] }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative isolate flex min-h-svh items-center justify-center bg-navy-900 p-3 font-sans text-stone-800 antialiased md:p-5">
    @yield('content')
</body>
</html>
