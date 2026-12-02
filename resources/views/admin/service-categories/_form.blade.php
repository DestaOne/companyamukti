@csrf
<x-ui.input name="title" label="Judul lengkap (tampil di daftar layanan)" :value="old('title', $category->title ?? '')" required />
<x-ui.input name="tab" label="Nama singkat (tampil di kotak kategori)" :value="old('tab', $category->tab ?? '')" required />

<div class="flex gap-3">
    <x-ui.button type="submit">Simpan</x-ui.button>
    <x-ui.button variant="secondary" :href="route('admin.service-items.index')">Batal</x-ui.button>
</div>
