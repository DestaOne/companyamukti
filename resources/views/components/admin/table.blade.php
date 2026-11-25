{{-- Props: columns (array [label, class?]; class bisa berisi lebar kolom), maxHeight (kelas Tailwind; kosong = tanpa scroll), fixed (lebar kolom tetap sesuai class th). Slot: baris <tr> --}}
@props(['columns', 'maxHeight' => null, 'fixed' => false])
<div class="overflow-auto pr-2 [scrollbar-color:var(--color-admin-line)_transparent] [scrollbar-width:thin] {{ $maxHeight }}">
    <table class="w-full text-left text-sm {{ $fixed ? 'table-fixed' : '' }}">
        <thead class="sticky top-0 bg-admin-card text-xs text-admin-muted">
            <tr>
                @foreach ($columns as $column)
                    <th class="py-2 pr-3 {{ $fixed ? 'font-bold text-black' : 'font-normal' }} {{ $column['class'] ?? '' }}">{{ $column['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>{{ $slot }}</tbody>
    </table>
</div>
