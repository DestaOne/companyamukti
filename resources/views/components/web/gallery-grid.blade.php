{{-- Tanpa props. Slot: tile foto (ukuran lewat kelas tile dari GalleryPhotoService). Kerangka bento grid galeri, dipakai halaman publik dan pratinjau admin --}}
<div {{ $attributes->class(['grid grid-flow-dense auto-rows-[10rem] grid-cols-2 gap-3 sm:auto-rows-[12rem] md:auto-rows-[14rem] md:grid-cols-4 md:gap-4']) }}>
    {{ $slot }}
</div>
