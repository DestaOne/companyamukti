<x-layouts.admin :title="$label" :heading="$label">
    <div class="flex min-h-96 flex-col items-center justify-center rounded-3xl bg-white/5 p-8 text-center">
        <p class="text-lg font-semibold text-white">Pengelolaan {{ $label }}</p>
        <p class="mt-2 max-w-sm text-sm text-stone-400">Fitur untuk mengelola konten halaman {{ $label }} akan segera tersedia.</p>
        <a href="{{ route($publicRoute) }}" target="_blank" rel="noopener" class="mt-6 bg-brand-600 px-6 py-3 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-brand-700">Lihat Halaman ↗</a>
    </div>
</x-layouts.admin>
