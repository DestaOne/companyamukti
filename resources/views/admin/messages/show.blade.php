@extends('layouts.app')

@section('title', 'Detail Pesan')
@section('heading', 'Detail Pesan')

@section('content')
    <x-admin.back-link :href="route('admin.messages.index')" />

    <div class="grid items-start gap-6 lg:grid-cols-3">
        {{-- Kiri: isi pesan --}}
        <x-admin.card class="lg:col-span-2" :title="$message->subject" :subtitle="'Diterima '.$message->received_at">
            <p class="mt-6 whitespace-pre-line break-words border-t border-admin-line pt-6 text-sm leading-relaxed text-black">{{ $message->body }}</p>
        </x-admin.card>

        {{-- Kanan: data pengirim dan tombol balas --}}
        <x-admin.card title="Data Pengirim">
            <dl class="mt-4 space-y-4 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-admin-muted">Nama</dt>
                    <dd class="mt-1 break-words text-black">{{ $message->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-admin-muted">Email</dt>
                    <dd class="mt-1 break-all text-black">{{ $message->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-admin-muted">Telepon / WhatsApp</dt>
                    <dd class="mt-1 break-words text-black">{{ $message->phone }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 border-t border-admin-line pt-6">
                <x-ui.button :href="$message->whatsapp_url" target="_blank" rel="noopener">Balas via WhatsApp</x-ui.button>
                <x-ui.button :href="$message->reply_mail_url">Balas via Email</x-ui.button>
                <x-admin.delete-button name="delete-message" label="Hapus Pesan" />
            </div>
            <x-ui.confirm-delete name="delete-message" :action="route('admin.messages.destroy', $message)" message="Pesan ini akan dihapus permanen." />
        </x-admin.card>
    </div>
@endsection
