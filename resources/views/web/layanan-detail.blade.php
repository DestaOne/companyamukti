@extends('layouts.public', ['transparentNav' => true])

@section('title', $service->title)
@section('description', \Illuminate\Support\Str::limit($service->description, 155))
@section('og_image', $service->image_url)

@section('content')
    <x-web.hero
        height="min-h-[26rem] md:min-h-[30rem]"
        under-nav
        :title="$service->category->tab"
        image="{{ $service->image_url }}" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-20 lg:px-8">
        <a href="{{ route('layanan') }}#{{ $service->category->slug }}" class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-widest text-brand-600 transition hover:gap-3 hover:text-navy-900">
            <span aria-hidden="true">&larr;</span> Semua Layanan
        </a>

        <div class="mt-8 grid lg:grid-cols-[2fr_3fr]">
            <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="aspect-[4/3] w-full object-cover lg:aspect-auto lg:h-full lg:min-h-[34rem]">

            <div class="flex flex-col justify-center border-t-4 border-brand-600 bg-stone-50 p-8 sm:p-10 lg:border-l-4 lg:border-t-0 lg:p-14">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">{{ $service->category->title }}</p>
                <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-navy-900 md:text-4xl">{{ $service->title }}</h1>
                <span class="mt-8 h-px w-16 bg-navy-900/30" aria-hidden="true"></span>
                <p class="mt-8 text-lg leading-relaxed text-stone-600">{{ $service->description }}</p>

                @if (! empty($service->products))
                    <h2 class="mt-10 text-xs font-bold uppercase tracking-[0.2em] text-navy-900">Produk yang Tersedia</h2>
                    <ul class="mt-4 grid gap-x-8 gap-y-3 text-stone-700 sm:grid-cols-2">
                        @foreach ($service->products as $product)
                            <li class="flex items-start gap-3">
                                <span class="mt-2 size-2 shrink-0 bg-brand-600" aria-hidden="true"></span>
                                {{ $product }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    <x-web.cta title="Tertarik dengan layanan ini?" image="{{ asset('images/cta.jpg') }}" />
@endsection
