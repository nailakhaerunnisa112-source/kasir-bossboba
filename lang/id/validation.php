<?php

return [
    'required' => ':Attribute wajib diisi.',
    'email' => ':Attribute harus berupa alamat email yang benar.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'string' => ':Attribute harus berupa teks.',
    'uuid' => ':Attribute tidak valid.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'regex' => 'Format :attribute tidak benar.',
    'url' => ':Attribute harus berupa link yang diawali https://',
    'file' => ':Attribute harus berupa file.',
    'uploaded' => ':Attribute gagal diunggah. Ukurannya mungkin terlalu besar (maksimal 2 MB).',
    'mimetypes' => ':Attribute harus berupa gambar JPG, PNG, atau WebP.',
    'dimensions' => ':Attribute bukan gambar yang bisa dibaca atau ukurannya terlalu besar.',
    'array' => ':Attribute tidak valid.',
    'min' => ['numeric' => ':Attribute minimal :min.', 'string' => ':Attribute minimal :min karakter.', 'array' => ':Attribute minimal :min.', 'file' => ':Attribute minimal :min KB.'],
    'max' => ['numeric' => ':Attribute maksimal :max.', 'string' => ':Attribute maksimal :max karakter.', 'array' => ':Attribute maksimal :max.', 'file' => ':Attribute maksimal :max KB.'],
    'attributes' => [
        'name' => 'nama', 'full_name' => 'nama', 'category_id' => 'kategori', 'price' => 'harga', 'description' => 'deskripsi', 'size' => 'ukuran',
        'sort_order' => 'urutan', 'foto' => 'foto', 'qris' => 'gambar QRIS', 'referensi' => 'nomor referensi', 'alasan' => 'alasan', 'jumlah' => 'jumlah',
        'product_id' => 'produk', 'email' => 'email', 'password' => 'password', 'store_name' => 'nama toko', 'maps_url' => 'link Google Maps',
        'max_discount_percent' => 'batas diskon', 'varian_harga.*' => 'harga varian', 'varian_nama.*' => 'nama varian', 'items' => 'pesanan', 'uang' => 'uang diterima',
    ],
];
