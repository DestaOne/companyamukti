{{-- Props: tiles (daftar kelas ukuran tile menurut posisi; bawaan config galeri.tiles). Urutan tersimpan otomatis saat tile dilepas. Slot: tile dengan atribut data-sort-item, data-id, draggable="true" dan <input form="gallery-order" name="order[]">. Perilaku drag ada di resources/js/sortable-gallery.js --}}
@props(['tiles' => config('galeri.tiles')])
<div x-data="sortableGallery(@js($tiles))"
     x-on:dragstart="start($event)" x-on:dragover="over($event)" x-on:drop.prevent x-on:dragend="end()">
    <div class="mb-6 border border-brand-100 bg-brand-50 p-4">
        <p class="flex items-center gap-3 text-sm font-semibold text-black">
            <svg class="size-5 shrink-0 text-brand-600" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/></svg>
            Posisi gambar bisa dipindahkan: tarik (drag) sebuah gambar lalu lepas di posisi yang diinginkan. Urutan langsung tersimpan.
        </p>
        <form id="gallery-order" x-ref="orderForm" method="POST" action="{{ route('admin.gallery-photos.reorder') }}">
            @csrf
            @method('PUT')
        </form>
    </div>

    {{ $slot }}
</div>
