{{-- Props: seconds (sisa detik terkunci, 0 = aktif). Slot: label tombol. Tombol nonaktif sambil hitung mundur, aktif lagi saat habis --}}
@props(['seconds' => 0])
<button type="submit"
        x-data="{
            left: {{ (int) $seconds }},
            init() {
                if (this.left <= 0) return;
                const timer = setInterval(() => {
                    this.left--;
                    if (this.left <= 0) clearInterval(timer);
                }, 1000);
            },
        }"
        :disabled="left > 0"
        {{ $attributes->merge(['class' => 'w-full rounded-xl bg-brand-600 px-8 py-3.5 text-sm font-semibold text-white transition hover:bg-brand-700 disabled:cursor-not-allowed disabled:bg-stone-400 disabled:hover:bg-stone-400']) }}>
    <span x-show="left <= 0">{{ $slot }}</span>
    <span x-show="left > 0" x-cloak>Coba lagi dalam <span x-text="left"></span> detik</span>
</button>
