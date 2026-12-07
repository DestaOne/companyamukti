@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Overview')

@section('content')
    {{-- Akses cepat --}}
    <section aria-labelledby="akses-cepat" class="relative isolate overflow-hidden border border-navy-900 bg-gradient-to-r from-navy-900 via-navy-700 to-brand-700 p-6">
        {{-- Dekorasi garis futuristik --}}
        <svg class="pointer-events-none absolute inset-y-0 right-0 -z-10 h-full w-2/3 max-w-xl" viewBox="0 0 480 140" preserveAspectRatio="xMaxYMid slice" fill="none" aria-hidden="true">
            <g stroke-linecap="square" stroke-linejoin="miter">
                <path d="M480 22H350l-24 24H210l-18 18H90" stroke="#fff" stroke-opacity=".3" stroke-width="1.5"/>
                <path d="M480 62H400l-20 20H300l-16 16H220" stroke="#fbdcdd" stroke-opacity=".5" stroke-width="1.5"/>
                <path d="M480 112H430l-18-18H340l-14-14H270" stroke="#fff" stroke-opacity=".25" stroke-width="1.5"/>
                <path d="M480 4H420" stroke="#fff" stroke-opacity=".8" stroke-width="3"/>
            </g>
            <g fill="#1f3447" stroke-width="1.5">
                <circle cx="90" cy="64" r="3.5" stroke="#fff"/>
                <circle cx="220" cy="98" r="3.5" stroke="#fbdcdd"/>
                <circle cx="270" cy="80" r="3.5" stroke="#fff"/>
            </g>
            <path d="M470 130v-14h-14" stroke="#fff" stroke-opacity=".6" stroke-width="1.5"/>
        </svg>
        <span class="pointer-events-none absolute left-0 top-0 h-3 w-3 border-l-2 border-t-2 border-white" aria-hidden="true"></span>
        <h2 id="akses-cepat" class="text-xs font-semibold uppercase tracking-widest text-white">Akses Cepat</h2>
        <div class="mt-4 flex flex-wrap gap-3">
            <x-ui.button variant="light" :href="route('admin.service-items.create')" class="text-brand-700!">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah Layanan
            </x-ui.button>
            <x-ui.button variant="light" :href="route('admin.gallery-photos.create')">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah Galeri
            </x-ui.button>
        </div>
    </section>

    {{-- Ringkasan --}}
    <section class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2" aria-label="Ringkasan">
        <x-admin.stat-card label="Total Layanan" :value="$serviceCount">
            <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ config('admin.sections.layanan.icon') }}"/></svg>
        </x-admin.stat-card>
        <x-admin.stat-card label="Total Gambar" :value="$galleryCount">
            <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ config('admin.sections.galeri.icon') }}"/></svg>
        </x-admin.stat-card>
    </section>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-5">
        {{-- Daftar layanan --}}
        <x-admin.card class="xl:col-span-3" title="Daftar Layanan" :subtitle="$serviceCount.' layanan'">
            <x-slot:action>
                <a href="{{ route('admin.service-items.index') }}" class="text-xs text-navy-900 hover:text-brand-700">Lihat semua →</a>
            </x-slot:action>
            <div class="mt-4">
                <x-admin.table max-height="max-h-[28rem]" :columns="[['label' => 'Layanan'], ['label' => 'Kategori', 'class' => 'hidden sm:table-cell'], ['label' => 'Opsi', 'class' => 'text-right']]">
                    @foreach ($services as $service)
                        <tr class="border-t border-admin-line/60">
                            <td class="py-2.5 pr-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $service->image_url }}" alt="" class="size-9 shrink-0 rounded-full object-cover">
                                    <span class="text-navy-900">{{ $service->title }}</span>
                                </div>
                            </td>
                            <td class="hidden py-2.5 pr-3 text-admin-muted sm:table-cell">{{ $service->category->tab }}</td>
                            <td class="py-2.5 text-right">
                                <span class="inline-flex gap-3 text-xs">
                                    <a href="{{ route('admin.service-items.edit', $service) }}" class="text-navy-900 hover:text-brand-700">Edit</a>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </x-admin.table>
            </div>
        </x-admin.card>

        {{-- Daftar pesan --}}
        <x-admin.card class="xl:col-span-2" title="Pesan Masuk" :subtitle="$unreadCount.' belum dibaca'">
            <x-slot:action>
                <a href="{{ route('admin.messages.index') }}" class="text-xs text-navy-900 hover:text-brand-700">Lihat semua →</a>
            </x-slot:action>
            <ul class="mt-4 divide-y divide-admin-line/60">
                @forelse ($messages as $message)
                    <li>
                        <a href="{{ route('admin.messages.show', $message) }}" class="flex gap-3 py-3 transition hover:bg-white/60">
                            <x-admin.avatar :initials="mb_strtoupper(mb_substr($message->name, 0, 1))" />
                            <span class="min-w-0 flex-1">
                                <span class="flex items-baseline justify-between gap-2">
                                    <span class="truncate text-sm text-navy-900 {{ $message->read_at ? '' : 'font-semibold' }}">{{ $message->name }}</span>
                                    <span class="shrink-0 text-xs text-admin-muted">{{ $message->received_at }}</span>
                                </span>
                                <span class="block truncate text-xs text-admin-muted">{{ $message->subject }}: {{ $message->body }}</span>
                            </span>
                            @unless ($message->read_at)
                                <span class="mt-1.5 size-2 shrink-0 rounded-full bg-brand-600" aria-label="Belum dibaca"></span>
                            @endunless
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-admin-muted">Belum ada pesan masuk.</li>
                @endforelse
            </ul>
        </x-admin.card>
    </div>
@endsection
