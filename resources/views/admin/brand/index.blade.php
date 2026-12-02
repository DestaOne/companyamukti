@extends('layouts.app')

@section('title', 'Logo')
@section('heading', 'Logo')

@section('content')
    <p class="mb-6 max-w-2xl text-sm text-admin-muted">Ganti logo website dan ikon tab browser. Pilih gambar, lalu klik Simpan. Format PNG, JPG, atau WEBP, maksimal 2 MB.</p>

    <div class="grid gap-6 xl:grid-cols-3">
        @foreach ($slots as $slot)
            <x-admin.card :title="$slot['label']" :subtitle="$slot['description']" class="flex flex-col gap-5">
                <form method="POST" action="{{ route('admin.brand.update', $slot['key']) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-ui.file-upload :name="$slot['key']" :current="$slot['url']" fit="contain" />
                    <x-ui.button type="submit">Simpan</x-ui.button>
                </form>

                @if ($slot['custom'])
                    <x-admin.delete-button :name="'reset-'.$slot['key']" label="Kembalikan ke semula" variant="secondary" />
                    <x-ui.confirm-delete :name="'reset-'.$slot['key']" :action="route('admin.brand.destroy', $slot['key'])"
                                         title="Kembalikan logo?" confirm="Kembalikan"
                                         message="Logo yang Anda upload akan dihapus dan diganti dengan logo bawaan." />
                @else
                    <p class="text-xs text-admin-muted">Sedang memakai logo bawaan.</p>
                @endif
            </x-admin.card>
        @endforeach
    </div>
@endsection
