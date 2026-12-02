@extends('layouts.app')

@section('title', 'Pesan')
@section('heading', 'Pesan')

@section('content')
    <x-admin.card title="Pesan Masuk" :subtitle="$messages->total().' pesan dari formulir Hubungi Kami'">
        <div class="mt-4">
            <x-admin.table fixed :columns="[
                ['label' => 'Pengirim', 'class' => 'w-40 py-3 pl-3 text-xs uppercase tracking-wider md:w-56'],
                ['label' => 'Subjek', 'class' => 'py-3 text-xs uppercase tracking-wider'],
                ['label' => 'Diterima', 'class' => 'hidden w-44 py-3 text-xs uppercase tracking-wider sm:table-cell'],
                ['label' => 'Opsi', 'class' => 'w-24 py-3 pr-3 text-right text-xs uppercase tracking-wider'],
            ]">
                @forelse ($messages as $message)
                    <tr class="border-t border-admin-line transition hover:bg-white/70">
                        <td class="py-3 pl-3 pr-4 align-middle">
                            <p class="truncate text-black {{ $message->read_at ? '' : 'font-bold' }}" title="{{ $message->name }}">{{ $message->name }}</p>
                            <p class="truncate text-xs text-admin-muted">{{ $message->email }}</p>
                        </td>
                        <td class="py-3 pr-4 align-middle">
                            <p class="line-clamp-2 break-words text-black {{ $message->read_at ? '' : 'font-bold' }}">
                                @unless ($message->read_at)
                                    <x-ui.badge variant="danger" class="mr-1">Baru</x-ui.badge>
                                @endunless
                                {{ $message->subject }}
                            </p>
                        </td>
                        <td class="hidden py-3 pr-4 align-middle text-black sm:table-cell">{{ $message->received_at }}</td>
                        <td class="py-3 pr-3 text-right align-middle">
                            <x-ui.button variant="secondary" :href="route('admin.messages.show', $message)" class="px-3! py-1.5!">Buka</x-ui.button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-8 text-center text-admin-muted">Belum ada pesan.</td></tr>
                @endforelse
            </x-admin.table>
        </div>

        {{ $messages->links('pagination.admin') }}
    </x-admin.card>
@endsection
