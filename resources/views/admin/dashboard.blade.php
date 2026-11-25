@php
    $categories = config('layanan');
    $services = collect($categories)->flatMap(fn ($c) => collect($c['services'])->map(fn ($s) => $s + ['category' => $c['tab']]));
    $galleryCount = count(glob(public_path('images/galeri/*.jpg')));

    // Placeholder pesan masuk (belum terhubung ke data)
    $messages = [
        ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'text' => 'Selamat siang, apakah tersedia pembelian grosir untuk produk makanan?', 'time' => '10 menit lalu', 'unread' => true],
        ['name' => 'Ayu Lestari', 'email' => 'ayu@example.com', 'text' => 'Mohon info daftar harga perlengkapan rumah tangga.', 'time' => '2 jam lalu', 'unread' => true],
        ['name' => 'Komang Putra', 'email' => 'komang@example.com', 'text' => 'Apakah bisa pengiriman ke luar Bali?', 'time' => 'Kemarin', 'unread' => false],
        ['name' => 'Rina Wijaya', 'email' => 'rina@example.com', 'text' => 'Terima kasih, barang sudah sampai dengan baik.', 'time' => '2 hari lalu', 'unread' => false],
    ];
@endphp
<x-layouts.admin title="Dashboard" heading="Overview">
    {{-- Akses cepat --}}
    <section aria-labelledby="akses-cepat">
        <h2 id="akses-cepat" class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-stone-400">Akses Cepat</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ([
                ['title' => 'Tambah Layanan', 'desc' => 'Buat layanan baru untuk ditampilkan di website.', 'icon' => 'M12 4.5v15m7.5-7.5h-15'],
                ['title' => 'Tambah Galeri', 'desc' => 'Unggah gambar baru ke galeri website.', 'icon' => 'M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.78 5.25 5.25 0 0 1 10.23-1.5A3.75 3.75 0 0 1 17.25 19.5H6.75Z'],
            ] as $q)
                <a href="#" role="button" aria-disabled="true" class="group flex items-center gap-5 rounded-3xl bg-brand-600 p-6 text-white transition hover:bg-brand-700">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-white text-brand-600">
                        <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $q['icon'] }}"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-lg font-semibold">{{ $q['title'] }}</span>
                        <span class="block text-sm text-white/80">{{ $q['desc'] }}</span>
                    </span>
                    <span class="text-2xl transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Ringkasan --}}
    <section class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2" aria-label="Ringkasan">
        <div class="flex items-center justify-between rounded-3xl bg-white/5 p-6">
            <div>
                <p class="text-sm text-stone-400">Total Layanan</p>
                <p class="mt-1 text-5xl font-semibold text-white">{{ $services->count() }}</p>
            </div>
            <span class="flex size-14 items-center justify-center rounded-2xl bg-white/10 text-brand-100">
                <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25a2.25 2.25 0 0 1-2.25-2.25v-2.25Z"/></svg>
            </span>
        </div>
        <div class="flex items-center justify-between rounded-3xl bg-white/5 p-6">
            <div>
                <p class="text-sm text-stone-400">Total Gambar</p>
                <p class="mt-1 text-5xl font-semibold text-white">{{ $galleryCount }}</p>
            </div>
            <span class="flex size-14 items-center justify-center rounded-2xl bg-white/10 text-brand-100">
                <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.16-5.16a2.25 2.25 0 0 1 3.18 0l5.16 5.16m-1.5-1.5 1.41-1.41a2.25 2.25 0 0 1 3.18 0l2.25 2.25M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75a1.5 1.5 0 0 0-1.5 1.5v15A1.5 1.5 0 0 0 3.75 21Zm10.5-11.25h.01v.01h-.01V9.75Z"/></svg>
            </span>
        </div>
    </section>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-5">
        {{-- Daftar layanan --}}
        <section class="rounded-3xl bg-white/5 p-6 xl:col-span-3">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-white">Daftar Layanan</h2>
                    <p class="text-xs text-stone-400">{{ $services->count() }} layanan</p>
                </div>
                <a href="{{ route('dashboard.section', 'layanan') }}" class="text-xs text-stone-300 hover:text-white">Lihat semua →</a>
            </div>
            <div class="mt-4 max-h-[28rem] overflow-auto pr-2 [scrollbar-color:#5b82a8_transparent] [scrollbar-width:thin]">
                <table class="w-full text-left text-sm">
                    <thead class="sticky top-0 bg-[#2a3d4f] text-xs text-stone-400">
                        <tr><th class="py-2 pr-3 font-normal">Layanan</th><th class="hidden py-2 pr-3 font-normal sm:table-cell">Kategori</th><th class="py-2 text-right font-normal">Opsi</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $s)
                            <tr class="border-t border-white/5">
                                <td class="py-2.5 pr-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset($s['image']) }}" alt="" class="size-9 shrink-0 rounded-full object-cover">
                                        <span class="text-white">{{ $s['title'] }}</span>
                                    </div>
                                </td>
                                <td class="hidden py-2.5 pr-3 text-stone-400 sm:table-cell">{{ $s['category'] }}</td>
                                <td class="py-2.5 text-right">
                                    <span class="inline-flex gap-3 text-xs">
                                        <a href="#" class="text-stone-300 hover:text-white">Edit</a>
                                        <a href="#" class="text-brand-100 hover:text-white">Hapus</a>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Daftar pesan --}}
        <section class="rounded-3xl bg-white/5 p-6 xl:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-white">Pesan Masuk</h2>
                    <p class="text-xs text-stone-400">{{ collect($messages)->where('unread', true)->count() }} belum dibaca</p>
                </div>
                <a href="#" class="text-xs text-stone-300 hover:text-white">Lihat semua →</a>
            </div>
            <ul class="mt-4 divide-y divide-white/5">
                @foreach ($messages as $m)
                    <li>
                        <a href="#" class="flex gap-3 rounded-xl py-3 transition hover:bg-white/5">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-navy-700 text-sm font-semibold text-white">{{ mb_strtoupper(mb_substr($m['name'], 0, 1)) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-baseline justify-between gap-2">
                                    <span class="truncate text-sm {{ $m['unread'] ? 'font-semibold text-white' : 'text-stone-300' }}">{{ $m['name'] }}</span>
                                    <span class="shrink-0 text-xs text-stone-500">{{ $m['time'] }}</span>
                                </span>
                                <span class="block truncate text-xs text-stone-400">{{ $m['text'] }}</span>
                            </span>
                            @if ($m['unread'])
                                <span class="mt-1.5 size-2 shrink-0 rounded-full bg-brand-600" aria-label="Belum dibaca"></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-layouts.admin>
