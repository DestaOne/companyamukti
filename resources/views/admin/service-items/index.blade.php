@extends('layouts.app')

@section('title', 'Layanan')
@section('heading', 'Layanan')

@section('content')
    <p class="mb-4 text-sm text-admin-muted">Tampilan halaman Layanan. Klik sebuah kotak kategori untuk mengeditnya, atau kelola semua layanan di tabel bawah.</p>

    <div class="-mx-4 overflow-hidden border-y border-admin-line bg-white md:-mx-8">
        <x-admin.preview-block :href="route('admin.home-sections.edit', 'layanan-hero')" label="Hero">
            <x-web.hero height="min-h-[26rem]" :title="$hero->title" :description="$hero->description" :image="$hero->image_url" />
        </x-admin.preview-block>

        <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-20">
            <x-web.section-heading :title="config('pages.layanan.heading_title')" :description="config('pages.layanan.heading_description')" />

            <div class="mt-10 flex justify-end">
                <x-ui.button :href="route('admin.service-categories.create')">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Tambah Kategori
                </x-ui.button>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4">
                @foreach ($categories as $category)
                    <x-admin.preview-block :href="route('admin.service-categories.edit', $category)" label="Kategori" class="flex min-h-32 flex-col justify-between border border-stone-200 bg-white p-4 md:min-h-40 md:p-6">
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-xs font-bold tracking-widest text-brand-600">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <svg class="size-7 shrink-0 text-navy-900 md:size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $category->icon }}" /></svg>
                        </div>
                        <h3 class="mt-4 break-words text-sm font-bold uppercase leading-snug tracking-tight text-navy-900 md:text-base">{{ $category->tab }}</h3>
                    </x-admin.preview-block>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Tabel semua layanan --}}
    <x-admin.card class="mt-8" title="Semua Layanan" :subtitle="$services->count().' layanan'">
        <x-slot:action>
            <x-ui.button :href="route('admin.service-items.create')">Tambah Layanan</x-ui.button>
        </x-slot:action>

        <x-admin.live-search class="mt-4" placeholder="Cari judul, deskripsi, atau kategori..." :filters="$categories->pluck('tab', 'id')->all()">
            <x-admin.table fixed max-height="max-h-[53rem]" :columns="[
                ['label' => 'Gambar', 'class' => 'w-24 py-3 pl-3 text-xs uppercase tracking-wider'],
                ['label' => 'Judul', 'class' => 'w-2/5 py-3 text-xs uppercase tracking-wider md:w-1/4'],
                ['label' => 'Deskripsi', 'class' => 'hidden py-3 text-xs uppercase tracking-wider md:table-cell'],
                ['label' => 'Kategori', 'class' => 'hidden w-48 py-3 text-xs uppercase tracking-wider sm:table-cell'],
                ['label' => 'Opsi', 'class' => 'w-36 py-3 pr-3 text-right text-xs uppercase tracking-wider'],
            ]">
                @foreach ($services as $service)
                    <tr class="border-t border-admin-line transition hover:bg-white/70" data-search="{{ Str::lower($service->title.' '.$service->description.' '.$service->category->tab) }}" data-filter="{{ $service->service_category_id }}" x-show="match($el)">
                        <td class="py-3 pl-3 pr-3"><img src="{{ $service->image_url }}" alt="" class="h-14 w-20 object-cover"></td>
                        <td class="py-3 pr-4 align-middle"><p class="line-clamp-2 break-words font-bold text-black" title="{{ $service->title }}">{{ $service->title }}</p></td>
                        <td class="hidden py-3 pr-4 align-middle md:table-cell"><p class="line-clamp-2 break-words font-semibold text-black" title="{{ $service->description }}">{{ $service->description }}</p></td>
                        <td class="hidden py-3 pr-4 align-middle sm:table-cell"><x-ui.badge class="max-w-full truncate align-middle text-black!" title="{{ $service->category->tab }}">{{ $service->category->tab }}</x-ui.badge></td>
                        <td class="py-3 pr-3 text-right align-middle">
                            <span class="inline-flex gap-2">
                                <x-ui.button variant="secondary" :href="route('admin.service-items.edit', $service)" class="px-3! py-1.5!">Edit</x-ui.button>
                                <x-admin.delete-button :name="'delete-service-'.$service->id" class="px-3! py-1.5!" />
                            </span>
                            <x-ui.confirm-delete :name="'delete-service-'.$service->id" :action="route('admin.service-items.destroy', $service)" message="Layanan ini akan dihapus beserta gambarnya." />
                        </td>
                    </tr>
                @endforeach
            </x-admin.table>
        </x-admin.live-search>
    </x-admin.card>

    {{-- CTA halaman Layanan (bagian paling bawah halaman publik) --}}
    <div class="-mx-4 mt-8 overflow-hidden border-y border-admin-line md:-mx-8">
        <x-admin.cta-preview :section="$cta" key="layanan-cta" />
    </div>
@endsection
