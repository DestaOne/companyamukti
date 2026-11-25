{{-- Props: company (CompanyProfile, diisi otomatis lewat view composer) --}}
<footer class="relative bg-navy-900 text-stone-300">
    {{-- Ombak dua lapis di tepi atas footer agar transisi dari bagian di atasnya halus --}}
    <x-web.wave class="absolute inset-x-0 bottom-full h-16 -scale-x-100 text-navy-700/50 md:h-24" />
    <x-web.wave class="absolute inset-x-0 bottom-full h-12 text-navy-900 md:h-20" />

    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3">
        <div>
            <a href="{{ route('home') }}" aria-label="Amukti Bumi, ke beranda">
                <x-ui.logo class="h-14 brightness-0 invert" />
            </a>
            <p class="mt-4 max-w-xs text-sm leading-relaxed text-stone-400">
                Deskripsi singkat perusahaan akan ditempatkan di sini.
            </p>
        </div>

        <div>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Kontak</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li>{{ $company->address }}</li>
                <li><a href="mailto:{{ $company->email }}" class="hover:text-white">{{ $company->email }}</a></li>
                <li><a href="tel:{{ $company->phone_href }}" class="hover:text-white">{{ $company->phone }}</a></li>
            </ul>
        </div>

        <div>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Layanan</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="#" class="hover:text-white">Layanan 1</a></li>
                <li><a href="#" class="hover:text-white">Layanan 2</a></li>
                <li><a href="#" class="hover:text-white">Layanan 3</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 py-5 text-center text-xs text-stone-1000">
        &copy; {{ date('Y') }} Amukti Bumi. Hak cipta dilindungi.
    </div>
</footer>
