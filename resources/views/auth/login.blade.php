<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Amukti Bumi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/favicon.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative isolate flex min-h-svh items-center justify-center bg-navy-900 p-3 font-sans text-stone-800 antialiased md:p-5">
    <img src="{{ asset('images/hero-layanan.jpg') }}" alt="" class="fixed inset-0 -z-20 size-full object-cover">
    <div class="fixed inset-0 -z-10 bg-navy-900/80"></div>

    <main class="grid w-full max-w-6xl gap-2 rounded-[2rem] bg-white p-2 shadow-2xl md:min-h-[calc(100svh-2.5rem)] md:grid-cols-2 md:gap-4">
        {{-- Panel gambar --}}
        <div class="relative isolate flex min-h-96 flex-col justify-between overflow-hidden rounded-3xl p-6 text-white md:p-10">
            <img src="{{ asset('images/hero-home.jpg') }}" alt="" class="absolute inset-0 -z-20 size-full object-cover">
            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-navy-900 via-navy-900/50 to-navy-900/30"></div>

            <p class="flex items-center gap-4 text-xs font-semibold uppercase tracking-[0.25em]">
                Admin Dashboard <span class="h-px w-24 bg-white/70" aria-hidden="true"></span>
            </p>

            <div>
                <h1 class="font-serif text-5xl font-medium leading-[1.05] md:text-6xl">Satu Tempat untuk Beragam Kebutuhan</h1>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-stone-200">Kelola konten dan informasi Amukti Bumi dari satu tempat, dengan mudah dan praktis.</p>
            </div>
        </div>

        {{-- Form --}}
        <div class="flex flex-col items-center px-4 py-8 md:px-10 md:py-10">
            <a href="{{ route('home') }}" aria-label="Amukti Bumi, ke beranda">
                <x-logo class="h-12 w-auto" />
            </a>

            <div class="flex w-full max-w-sm flex-1 flex-col justify-center py-10">
                <h2 class="text-center font-serif text-4xl font-medium text-navy-900 md:text-5xl">Selamat Datang</h2>
                <p class="mt-3 text-center text-sm text-stone-600">Masukkan email dan kata sandi untuk mengakses akun Anda.</p>

                <form method="POST" action="{{ route('login') }}" class="mt-10 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-navy-900">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Anda" required autofocus autocomplete="username"
                               class="mt-2 block w-full rounded-xl border border-transparent bg-stone-100 px-4 py-3.5 text-sm text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-brand-600 focus:bg-white @error('email') border-brand-600 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm text-brand-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-navy-900">Kata Sandi</label>
                        <div class="relative mt-2">
                            <input id="password" type="password" name="password" placeholder="Masukkan kata sandi Anda" required autocomplete="current-password"
                                   class="block w-full rounded-xl border border-transparent bg-stone-100 py-3.5 pl-4 pr-12 text-sm text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-brand-600 focus:bg-white @error('password') border-brand-600 @enderror">
                            <button type="button" data-password-toggle aria-label="Tampilkan kata sandi" aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-stone-500 transition hover:text-navy-900">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" /><circle cx="12" cy="12" r="3" /><path data-eye-off class="hidden" d="M4 4l16 16" /></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-brand-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-3 text-sm text-stone-600">
                        <input type="checkbox" name="remember" class="size-4 rounded accent-brand-600">
                        Ingat saya
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-brand-600 px-8 py-3.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                        Masuk
                    </button>
                </form>
            </div>

            <a href="{{ route('home') }}" class="text-sm text-stone-600 transition hover:text-brand-600">
                &larr; Kembali ke website
            </a>
        </div>
    </main>

    <script>
        document.querySelector('[data-password-toggle]')?.addEventListener('click', (e) => {
            const input = document.getElementById('password');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            e.currentTarget.setAttribute('aria-pressed', show);
            e.currentTarget.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            e.currentTarget.querySelector('[data-eye-off]').classList.toggle('hidden', !show);
        });
    </script>
</body>
</html>
