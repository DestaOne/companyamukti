@props(['items' => [
    ['title' => 'Produk Lengkap', 'description' => 'Dari makanan dan minuman, pakaian, furnitur, hingga komputer dan perlengkapan rumah tangga, semua tersedia dalam satu tempat.', 'image' => 'images/adv-1.jpg', 'icon' => 'M12 3 3 7.5v9L12 21l9-4.5v-9L12 3Zm0 9 9-4.5M12 12v9M12 12 3 7.5'],
    ['title' => 'Kualitas Terpilih', 'description' => 'Setiap produk kami pilih dengan cermat agar sesuai kebutuhan dan layak dipercaya, mulai dari kebutuhan sehari-hari hingga peralatan khusus.', 'image' => 'images/adv-2.jpg', 'icon' => 'M12 3 4 6v5.5c0 4.6 3.2 8.2 8 9.5 4.8-1.3 8-4.9 8-9.5V6l-8-3Zm-3.5 9 2.5 2.5 4.5-5'],
    ['title' => 'Mudah dan Praktis', 'description' => 'Tidak perlu berpindah-pindah toko. Cukup hubungi kami, dan kami bantu temukan produk yang Anda butuhkan.', 'image' => 'images/adv-3.jpg', 'icon' => 'M13 2 4 14h7l-1 8 9-12h-7l1-8Z'],
]])

<div {{ $attributes->class(['mx-auto grid max-w-6xl gap-6 px-4 sm:px-6 md:grid-cols-3']) }}>
    @foreach ($items as $i => $item)
        <article class="group relative isolate flex aspect-[4/5] flex-col justify-end overflow-hidden bg-navy-900 text-white">
            <img src="{{ asset($item['image']) }}" alt="" loading="lazy"
                 class="absolute inset-0 -z-20 size-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-navy-900/90 via-navy-900/30 to-transparent transition-colors duration-500 group-hover:from-navy-900/95 group-hover:via-navy-900/75 group-hover:to-navy-900/60"></div>
            <span class="absolute inset-y-0 left-0 w-1 origin-top scale-y-0 bg-brand-600 transition-transform duration-500 group-hover:scale-y-100"></span>

            <div class="p-6">
                <svg class="size-10 text-brand-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="{{ $item['icon'] }}" /></svg>
                <h3 class="mt-3text-2xl font-bold uppercase tracking-tight">{{ $item['title'] }}</h3>
                <p class="max-h-0 translate-y-4 overflow-hidden text-sm leading-relaxed text-stone-200 opacity-0 transition-all duration-500 group-hover:mt-3 group-hover:max-h-40 group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:mt-3 group-focus-within:max-h-40 group-focus-within:opacity-100">
                    {{ $item['description'] }}
                </p>
            </div>
        </article>
    @endforeach
</div>
