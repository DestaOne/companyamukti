{{-- Props: name (nama modal), action (URL DELETE), message, title, confirm (teks tombol), variant. Dibuka lewat $dispatch('open-modal', 'name') --}}
@props(['name', 'action', 'message' => 'Data yang dihapus tidak dapat dikembalikan.', 'title' => 'Hapus data?', 'confirm' => 'Hapus'])
<x-ui.modal :name="$name" :title="$title">
    <p class="text-sm text-admin-muted">{{ $message }}</p>
    <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-3">
        @csrf
        @method('DELETE')
        <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal')">Batal</x-ui.button>
        <x-ui.button type="submit" variant="danger">{{ $confirm }}</x-ui.button>
    </form>
</x-ui.modal>
