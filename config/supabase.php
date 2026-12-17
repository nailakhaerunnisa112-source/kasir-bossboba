<?php

return [
    'url' => rtrim((string) env('SUPABASE_URL', ''), '/'),

    // Kunci berhak rendah. Kunci lama bernama "anon" juga bisa dipakai di sini.
    'publishable_key' => (string) env('SUPABASE_PUBLISHABLE_KEY', ''),

    // Kunci rahasia. Hanya dibaca di server, tidak pernah dikirim ke browser.
    'secret_key' => (string) env('SUPABASE_SECRET_KEY', ''),

    // Bucket Storage untuk foto produk dan gambar QRIS.
    'bucket' => 'toko',
];
