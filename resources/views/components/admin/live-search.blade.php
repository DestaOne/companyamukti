{{-- Props: placeholder, filters (array nilai => teks, opsional: dropdown di samping kolom cari), filterAll (teks pilihan semua). Slot: tabel/daftar yang barisnya memakai data-search="teks huruf kecil", data-filter="nilai filter" (jika ada filters), dan x-show="match($el)". Menyaring langsung di browser tanpa muat ulang --}}
@props(['placeholder' => 'Cari...', 'filters' => [], 'filterAll' => 'Semua kategori'])
<div {{ $attributes }} x-data="{
         q: '',
         filter: '',
         empty: false,
         match(row) {
             if (this.filter !== '' && row.dataset.filter !== this.filter) return false;
             return this.q.toLowerCase().split(/\s+/).filter(Boolean).every((word) => row.dataset.search.includes(word));
         },
     }"
     x-effect="empty = ![...$el.querySelectorAll('[data-search]')].some((row) => match(row))">
    <div class="flex flex-col gap-3 sm:flex-row">
        <x-ui.input name="search" type="search" :placeholder="$placeholder" aria-label="{{ $placeholder }}" autocomplete="off" x-model="q" class="max-w-sm" />

        @if ($filters)
            <x-ui.select name="filter" :options="['' => $filterAll] + $filters" aria-label="Filter kategori" x-model="filter" class="sm:w-64" />
        @endif
    </div>

    <div class="mt-4">{{ $slot }}</div>

    <p x-show="empty" x-cloak class="py-8 text-center text-sm text-admin-muted">Tidak ada data yang cocok dengan pencarian.</p>
</div>
