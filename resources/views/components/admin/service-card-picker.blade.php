{{-- Props: position (nomor card), services (id => title, description, image), selected (id terpilih), color (kelas warna card). Pratinjau card berubah dan langsung tersimpan saat dropdown diganti; dikirim sebagai cards[nomor] --}}
@props(['position', 'services', 'selected', 'color' => 'bg-navy-900'])
<div x-data="{ id: '{{ $selected }}', services: @js($services) }" class="flex flex-col gap-3">
    <article class="relative isolate flex h-80 flex-col overflow-hidden p-4 text-white {{ $color }}">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-b from-white/15 via-transparent to-black/10"></div>
        <div class="flex items-center gap-2">
            <span class="flex size-8 shrink-0 items-center justify-center border border-white/30 bg-white/10 text-xs font-bold">{{ str_pad($position, 2, '0', STR_PAD_LEFT) }}</span>
            <h3 class="line-clamp-2 text-base font-bold" x-text="services[id]?.title"></h3>
        </div>
        <p class="mt-4 line-clamp-4 text-sm leading-relaxed text-white/90" x-text="services[id]?.description"></p>
        <div class="relative mt-4 flex-1 overflow-hidden border-t border-white/20 pt-4">
            <img :src="services[id]?.image" alt="" class="size-full object-cover">
        </div>
    </article>

    <x-ui.select name="cards[{{ $position }}]" :options="collect($services)->map(fn ($service) => $service['title'])->all()" :selected="$selected" x-model="id" @change="$el.form.requestSubmit()" aria-label="Layanan untuk card {{ $position }}" />
</div>
