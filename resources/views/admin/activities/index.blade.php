@extends('layouts.app')

@section('title', 'Aktivitas')
@section('heading', 'Aktivitas')

@section('content')
    <x-admin.card title="Riwayat Aktivitas" :subtitle="$activities->total().' kegiatan tercatat'">
        <div class="mt-4">
            <x-admin.table fixed :columns="[
                ['label' => 'Tanggal & Jam', 'class' => 'w-44 py-3 pl-3 text-xs uppercase tracking-wider md:w-56'],
                ['label' => 'Kegiatan', 'class' => 'py-3 text-xs uppercase tracking-wider'],
                ['label' => 'Lokasi', 'class' => 'hidden w-40 py-3 text-xs uppercase tracking-wider sm:table-cell'],
            ]">
                @forelse ($activities as $activity)
                    <tr class="border-t border-admin-line">
                        <td class="py-3 pl-3 pr-4 align-top font-semibold text-black">{{ $activity->occurred_at }}</td>
                        <td class="break-words py-3 pr-4 align-top text-black">{{ $activity->description ?? $activity->action }}</td>
                        <td class="hidden py-3 pr-4 align-top sm:table-cell">
                            <x-ui.badge class="text-black!">{{ $activity->location ?? '-' }}</x-ui.badge>
                            @if ($activity->ip_address)
                                <p class="mt-1 text-xs text-admin-muted">{{ $activity->ip_address }}</p>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-8 text-center text-admin-muted">Belum ada aktivitas.</td></tr>
                @endforelse
            </x-admin.table>
        </div>

        {{ $activities->links('pagination.admin') }}
    </x-admin.card>
@endsection
