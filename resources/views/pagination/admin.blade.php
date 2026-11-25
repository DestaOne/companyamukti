{{-- Pagination admin: Sebelumnya / Halaman X dari Y / Berikutnya. Dipanggil lewat ->links('pagination.admin') --}}
@if ($paginator->hasPages())
    <nav class="mt-4 flex items-center justify-between gap-3 text-sm text-black" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span class="px-6 py-3 text-xs font-semibold uppercase tracking-widest text-admin-muted">Sebelumnya</span>
        @else
            <x-ui.button variant="secondary" :href="$paginator->previousPageUrl()">Sebelumnya</x-ui.button>
        @endif

        <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <x-ui.button variant="secondary" :href="$paginator->nextPageUrl()">Berikutnya</x-ui.button>
        @else
            <span class="px-6 py-3 text-xs font-semibold uppercase tracking-widest text-admin-muted">Berikutnya</span>
        @endif
    </nav>
@endif
