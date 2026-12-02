@extends('layouts.app')

@section('title', 'Galeri')
@section('heading', 'Galeri')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-admin-muted">Tampilan bento grid di halaman Galeri. Ukuran kotak mengikuti posisinya.</p>
        <x-ui.button :href="route('admin.gallery-photos.create')">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Gambar
        </x-ui.button>
    </div>

    <x-admin.sortable-gallery>
        <div class="-mx-4 overflow-hidden border-y border-admin-line bg-white md:-mx-8">
            <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 md:py-16">
                @if ($photos->isEmpty())
                    <p class="py-16 text-center text-sm text-admin-muted">Belum ada gambar. Klik Tambah Gambar untuk memulai.</p>
                @endif

                <x-web.gallery-grid>
                    @foreach ($photos as $photo)
                        <div data-sort-item data-id="{{ $photo->id }}" draggable="true"
                             class="group relative cursor-grab overflow-hidden bg-stone-200 active:cursor-grabbing {{ $photo->tile_class }}">
                            <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" draggable="false" loading="lazy" decoding="async" class="pointer-events-none size-full object-cover">
                            <input type="hidden" form="gallery-order" name="order[]" value="{{ $photo->id }}">

                            <span class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-900/90 to-transparent p-3 pt-10 text-xs font-semibold uppercase tracking-widest text-white">
                                <span class="line-clamp-2">{{ $photo->title }}</span>
                            </span>

                            <div class="absolute right-2 top-2 flex gap-1.5">
                                <button type="button" x-data x-on:click="$dispatch('open-modal', 'edit-photo-{{ $photo->id }}')" aria-label="Ubah judul {{ $photo->title }}"
                                        class="flex size-9 items-center justify-center bg-white text-navy-900 transition hover:bg-navy-900 hover:text-white">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.86 4.49 1.69-1.69a1.88 1.88 0 1 1 2.65 2.65L10.58 16.07a4.5 4.5 0 0 1-1.9 1.13L6 18l.8-2.69a4.5 4.5 0 0 1 1.13-1.9L16.86 4.49Zm0 0L19.5 7.13"/></svg>
                                </button>
                                <button type="button" x-data x-on:click="$dispatch('open-modal', 'delete-photo-{{ $photo->id }}')" aria-label="Hapus {{ $photo->title }}"
                                        class="flex size-9 items-center justify-center bg-brand-700 text-white transition hover:bg-brand-600">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.35 9m-4.78 0L9.26 9m9.97-3.21c.34.05.68.11 1.02.17m-1.02-.17-1.07 13.9a2.25 2.25 0 0 1-2.24 2.08H8.08a2.25 2.25 0 0 1-2.24-2.08L4.77 5.79m14.46 0a48.1 48.1 0 0 0-3.48-.4m-12 .57c.34-.06.68-.12 1.02-.17m0 0a48.1 48.1 0 0 1 3.48-.4m7.5 0v-.92c0-1.18-.91-2.16-2.09-2.2a51.96 51.96 0 0 0-3.32 0c-1.18.04-2.09 1.02-2.09 2.2v.92m7.5 0a48.67 48.67 0 0 0-7.5 0"/></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </x-web.gallery-grid>
            </section>
        </div>
    </x-admin.sortable-gallery>

    {{-- Modal ditaruh di luar grid agar tidak ikut ter-drag --}}
    @foreach ($photos as $photo)
        <x-ui.modal :name="'edit-photo-'.$photo->id" title="Ubah judul gambar">
            <form method="POST" action="{{ route('admin.gallery-photos.update', $photo) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-ui.input name="title" :id="'title-'.$photo->id" label="Judul" :value="$photo->title" required />
                <div class="flex justify-end gap-3">
                    <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal')">Batal</x-ui.button>
                    <x-ui.button type="submit">Simpan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>

        <x-ui.confirm-delete :name="'delete-photo-'.$photo->id" :action="route('admin.gallery-photos.destroy', $photo)" message="Gambar ini akan dihapus dari galeri beserta filenya." />
    @endforeach
@endsection
