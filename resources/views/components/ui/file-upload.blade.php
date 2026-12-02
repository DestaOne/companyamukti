{{-- Props: name (wajib), label, current (URL gambar saat ini, untuk halaman edit). Gambar/area pratinjau bisa diklik untuk memilih file. fit: cover (bawaan, dipotong) atau contain (utuh, untuk logo) --}}
@props(['name', 'label' => null, 'current' => null, 'fit' => 'cover'])
<div class="space-y-2"
     x-data="{
         preview: @js($current),
         pick(e) {
             const file = e.target.files[0];
             if (file) this.preview = URL.createObjectURL(file);
         },
     }">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-admin-muted">{{ $label }}</label>
    @endif

    <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/*" x-ref="file" class="sr-only"
           @change="pick($event)" {{ $attributes }}>

    <button type="button" x-on:click="$refs.file.click()"
            class="group relative block w-full max-w-md overflow-hidden border border-dashed border-admin-line bg-white text-left focus-visible:outline-2 focus-visible:outline-brand-600">
        <img x-show="preview" :src="preview" alt="Pratinjau gambar" class="aspect-video w-full {{ $fit === 'contain' ? 'object-contain p-4' : 'object-cover' }}">
        <span x-show="!preview" class="flex aspect-video w-full items-center justify-center text-sm text-admin-muted">Belum ada gambar</span>
        <span class="absolute inset-0 flex items-center justify-center bg-navy-900/60 text-xs font-semibold uppercase tracking-widest text-white opacity-0 transition group-hover:opacity-100 group-focus-visible:opacity-100"
              x-text="preview ? 'Klik untuk ganti gambar' : 'Klik untuk pilih gambar'"></span>
    </button>

    @error($name)
        <p class="text-sm text-brand-700" role="alert">{{ $message }}</p>
    @enderror
</div>
