{{-- Props: message (teks sukses), gmail (URL compose Gmail web), mailto (URL aplikasi email), seconds (hitung mundur sebelum dialihkan). Pengunjung dialihkan otomatis; tautan manual tersedia bila gagal --}}
@props(['message', 'gmail', 'mailto', 'seconds' => 4])
<div role="status" x-data="mailRedirect(@js(['gmail' => $gmail, 'mailto' => $mailto, 'seconds' => $seconds]))"
     {{ $attributes->merge(['class' => 'border-l-4 border-brand-600 bg-brand-50 p-4 text-sm text-navy-900']) }}>
    <p class="font-semibold">{{ $message }}</p>
    <p class="mt-2">
        Pesan Anda sudah terisi di email. Anda akan dialihkan ke email dalam <span x-text="Math.max(left, 0)">{{ $seconds }}</span> detik, lalu tekan kirim di sana.
        Jika tidak dialihkan,
        <a :href="url" href="{{ $gmail }}" class="font-semibold text-brand-700 underline">pindah ke email secara manual</a>.
    </p>
</div>
