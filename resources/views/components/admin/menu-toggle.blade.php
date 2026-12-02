{{-- Props: tidak ada. Tombol hamburger (hanya di layar kecil) yang membuka drawer <x-admin.sidebar> --}}
<button type="button" x-data x-on:click="$dispatch('toggle-sidebar')" aria-label="Buka menu" aria-controls="admin-sidebar"
        class="flex size-11 shrink-0 items-center justify-center border border-admin-line bg-white text-navy-900 md:hidden">
    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
</button>
