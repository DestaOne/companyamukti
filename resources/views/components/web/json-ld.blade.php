{{-- Props: tidak ada. Variabel $schema (data organisasi) diisi view composer di AppServiceProvider --}}
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
