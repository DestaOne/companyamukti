{{-- Props: services (daftar card: title, description, image, url, color; card 'more' => true untuk tautan lihat lainnya). Bawaan = placeholder --}}
@props(['services' => [
    ['title' => 'Layanan 1', 'description' => 'Deskripsi singkat layanan pertama akan ditempatkan di sini.', 'color' => 'bg-brand-600'],
    ['title' => 'Layanan 2', 'description' => 'Deskripsi singkat layanan kedua akan ditempatkan di sini.', 'color' => 'bg-navy-900'],
    ['title' => 'Layanan 3', 'description' => 'Deskripsi singkat layanan ketiga akan ditempatkan di sini.', 'color' => 'bg-navy-700'],
    ['title' => 'Layanan 4', 'description' => 'Deskripsi singkat layanan keempat akan ditempatkan di sini.', 'color' => 'bg-brand-700'],
    ['title' => 'Layanan 5', 'description' => 'Deskripsi singkat layanan kelima akan ditempatkan di sini.', 'color' => 'bg-navy-500'],
    ['title' => 'Lihat Layanan Lainnya', 'color' => 'bg-stone-800', 'more' => true],
]])

<div {{ $attributes->class(['relative']) }} data-carousel>
    <div class="flex cursor-grab select-none gap-6 overflow-x-auto py-10 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" data-carousel-track>
        @foreach ($services as $i => $service)
            <article class="group relative isolate flex h-[24rem] w-64 shrink-0 cursor-pointer flex-col overflow-hidden p-5 text-white transition duration-300 hover:z-10 hover:scale-105 hover:ring-2 hover:ring-offset-2 sm:w-80 {{ $i % 2 === 0 ? 'hover:ring-brand-600/60' : 'hover:ring-navy-700/60' }} {{ $service['color'] }}">
                <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-b from-white/15 via-transparent to-black/10"></div>

                @if ($service['more'] ?? false)
                    <h3 class="text-2xl font-bold leading-tight">{{ $service['title'] }}</h3>
                    <a href="{{ route('layanan') }}" class="mt-auto inline-flex size-14 items-center justify-center bg-brand-600 transition group-hover:bg-brand-700 after:absolute after:inset-0" aria-label="{{ $service['title'] }}">
                        <svg class="size-6 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg>
                    </a>
                @else
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="flex size-9 items-center justify-center border border-white/30 bg-white/10 text-xs font-bold">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="text-lg font-bold">{{ $service['title'] }}</h3>
                        </div>
                        <a href="{{ $service['url'] ?? '#' }}" aria-label="Lihat detail {{ $service['title'] }}"
                           class="flex size-9 shrink-0 items-center justify-center border border-white/30 transition group-hover:border-white group-hover:bg-white group-hover:text-navy-900 after:absolute after:inset-0">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
                        </a>
                    </div>

                    <p class="mt-5 line-clamp-4 text-sm leading-relaxed text-white/90">{{ $service['description'] }}</p>

                    <div class="relative mt-5 flex-1 overflow-hidden border-t border-white/20 pt-5">
                        @isset($service['image'])
                            <img src="{{ $service['image'] }}" alt="" class="absolute inset-x-0 bottom-0 top-6 size-[calc(100%-1.5rem)] object-cover">
                        @else
                            {{-- Placeholder pratinjau layanan --}}
                            <div class="space-y-2.5" aria-hidden="true">
                                @foreach ([100, 70, 40] as $opacity)
                                    <div class="flex items-center gap-3 border border-white/15 bg-white/10 p-3" style="opacity: {{ $opacity }}%">
                                        <span class="size-8 shrink-0 bg-white/25"></span>
                                        <span class="flex-1 space-y-2">
                                            <span class="block h-2.5 w-2/3 bg-white/45"></span>
                                            <span class="block h-2.5 w-1/3 bg-white/25"></span>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endisset
                    </div>
                @endif
            </article>
        @endforeach
    </div>

    <div class="mx-auto flex max-w-6xl justify-end gap-3 px-4 sm:px-6">
        @foreach (['prev' => 'm15 6-6 6 6 6', 'next' => 'm9 6 6 6-6 6'] as $dir => $path)
            <button type="button" data-carousel-{{ $dir }} aria-label="{{ $dir === 'prev' ? 'Sebelumnya' : 'Berikutnya' }}"
                    class="flex size-12 items-center justify-center border border-navy-900 text-navy-900 transition hover:bg-navy-900 hover:text-white">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="{{ $path }}" /></svg>
            </button>
        @endforeach
    </div>
</div>
