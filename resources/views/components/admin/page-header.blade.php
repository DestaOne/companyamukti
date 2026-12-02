{{-- Props: title. Slot: tombol aksi di kanan judul --}}
@props(['title'])
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <h2 class="text-xl font-semibold text-navy-900">{{ $title }}</h2>
    <div class="flex flex-wrap gap-3">{{ $slot }}</div>
</div>
