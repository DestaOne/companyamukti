@csrf
<x-ui.select name="service_category_id" label="Kategori" :options="$categoryOptions" :selected="old('service_category_id', $service->service_category_id ?? '')" />
<x-ui.input name="title" label="Judul" :value="old('title', $service->title ?? '')" required />
<x-ui.textarea name="description" label="Deskripsi" :value="old('description', $service->description ?? '')" required />
<x-ui.textarea name="products" label="Produk (satu produk per baris)" :value="old('products', isset($service) ? implode(PHP_EOL, $service->products ?? []) : '')" />
<x-ui.file-upload name="image" label="Gambar" :current="$service->image_url ?? null" />

<div class="flex gap-3">
    <x-ui.button type="submit">Simpan</x-ui.button>
    <x-ui.button variant="secondary" :href="route('admin.service-items.index')">Batal</x-ui.button>
</div>
