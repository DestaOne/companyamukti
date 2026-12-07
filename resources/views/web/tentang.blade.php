@extends('layouts.public', ['transparentNav' => true])

@section('title', 'Tentang')
@section('description', $hero->description)
@section('og_image', $hero->image_url)

@section('content')
    <x-web.hero
        height="min-h-svh"
        under-nav
        :title="$hero->title"
        :description="$hero->description"
        :image="$hero->image_url" />

    {{-- Latar belakang --}}
    <section id="latar-belakang" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
        <x-web.about-background :title="$background->title" :image="$background->image_url" :paragraphs="$backgroundParagraphs" />
    </section>

    {{-- Visi & misi --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
        <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">02 &middot; Arah Kami</p>
        <div class="mt-6 grid gap-12 md:grid-cols-2 md:gap-16">
            <x-web.about-vision :title="$vision->title" :text="$vision->description" />
            <x-web.about-mission :title="$missionHeading->title" :items="$missions" />
        </div>
    </section>

    {{-- Kontak --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:pb-28 md:pt-24">
        <div id="kontak" class="grid scroll-mt-[133px] gap-12 md:grid-cols-2 md:gap-16">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">03 &middot; Terhubung</p>
                <h2 class="mt-4 text-3xl font-extrabold uppercase leading-tight tracking-tight text-navy-900 sm:text-4xl">{{ $company->contact_title }}</h2>
                <p class="mt-6 text-lg leading-relaxed text-stone-600">{{ $company->contact_description }}</p>

                <x-web.contact-list class="mt-10" :contacts="$contacts" />
            </div>

            <div class="border border-stone-200 p-6 sm:p-8">
                <h3 class="text-xl font-bold uppercase tracking-tight text-navy-900">Kirim Pesan</h3>

                @if (session('error'))
                    <p role="alert" class="mt-6 border-l-4 border-brand-600 bg-brand-50 p-4 text-sm font-semibold text-brand-700">{{ session('error') }}</p>
                @endif

                @if (session('contact_sent'))
                    <x-web.mail-redirect-notice class="mt-6" :message="session('contact_sent')" :gmail="session('mail_links.gmail')" :mailto="session('mail_links.mailto')" />
                @endif

                <form method="POST" action="{{ route('kontak.kirim') }}" class="mt-6 space-y-5" novalidate>
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach ([
                            ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'autocomplete' => 'name'],
                            ['name' => 'phone', 'label' => 'No. Telp / WhatsApp', 'type' => 'tel', 'autocomplete' => 'tel'],
                        ] as $field)
                            <div>
                                <label for="{{ $field['name'] }}" class="block text-xs font-semibold uppercase tracking-widest text-stone-500">{{ $field['label'] }}</label>
                                <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}" autocomplete="{{ $field['autocomplete'] }}"
                                       value="{{ old($field['name']) }}" required
                                       class="mt-2 w-full border px-4 py-3 text-navy-900 outline-none focus:border-brand-600 {{ $errors->has($field['name']) ? 'border-brand-600' : 'border-stone-300' }}">
                                @error($field['name'])<p class="mt-1 text-sm text-brand-700">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>

                    @foreach ([
                        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email'],
                        ['name' => 'subject', 'label' => 'Subjek', 'type' => 'text', 'autocomplete' => 'off'],
                    ] as $field)
                        <div>
                            <label for="{{ $field['name'] }}" class="block text-xs font-semibold uppercase tracking-widest text-stone-500">{{ $field['label'] }}</label>
                            <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}" autocomplete="{{ $field['autocomplete'] }}"
                                   value="{{ old($field['name']) }}" required
                                   class="mt-2 w-full border px-4 py-3 text-navy-900 outline-none focus:border-brand-600 {{ $errors->has($field['name']) ? 'border-brand-600' : 'border-stone-300' }}">
                            @error($field['name'])<p class="mt-1 text-sm text-brand-700">{{ $message }}</p>@enderror
                        </div>
                    @endforeach

                    <div>
                        <label for="message" class="block text-xs font-semibold uppercase tracking-widest text-stone-500">Pesan</label>
                        <textarea id="message" name="message" rows="5" required
                                  class="mt-2 w-full border px-4 py-3 text-navy-900 outline-none focus:border-brand-600 {{ $errors->has('message') ? 'border-brand-600' : 'border-stone-300' }}">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-sm text-brand-700">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="bg-brand-600 px-8 py-3.5 text-sm font-semibold uppercase tracking-widest text-white transition hover:bg-brand-700">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <x-web.cta :title="$cta->title" :image="$cta->image_url" :label="$cta->button_text" />
@endsection
