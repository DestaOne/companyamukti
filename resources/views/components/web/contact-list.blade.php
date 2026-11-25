{{-- Props: contacts (daftar label, value, href, icon), plain (true = tanpa tautan, untuk pratinjau admin). Daftar alamat, email, telepon di halaman Tentang --}}
@props(['contacts', 'plain' => false])
<ul {{ $attributes->class(['divide-y divide-stone-200 border-y border-stone-200']) }}>
    @foreach ($contacts as $contact)
        <li>
            <{{ $plain ? 'div' : 'a' }} @unless ($plain) href="{{ $contact['href'] }}" @if ($loop->first) target="_blank" rel="noopener" @endif @endunless
               class="group flex gap-5 py-6 transition hover:bg-stone-50">
                <svg class="mt-0.5 size-7 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" aria-hidden="true"><path d="{{ $contact['icon'] }}" /></svg>
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-widest text-stone-500">{{ $contact['label'] }}</h3>
                    <p class="mt-1 break-words font-medium text-navy-900 group-hover:text-brand-700">{{ $contact['value'] }}</p>
                </div>
            </{{ $plain ? 'div' : 'a' }}>
        </li>
    @endforeach
</ul>
