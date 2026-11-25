{{-- Props: name (nama modal), action (URL DELETE), message. Dibuka lewat $dispatch('open-modal', 'name') --}}
@props(['name', 'action', 'message' => 'Data yang dihapus tidak dapat dikembalikan.'])
<x-ui.modal :name="$name" title="Hapus data?">
    <p class="text-sm text-admin-muted">{{ $message }}</p>
    <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-3">
        @csrf
        @method('DELETE')
        <x-ui.button variant="secondary" x-on:click="$dispatch('close-modal')">Batal</x-ui.button>
        <x-ui.button type="submit" variant="danger">Hapus</x-ui.button>
    </form>
</x-ui.modal>
