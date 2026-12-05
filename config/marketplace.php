<?php

return [
    // batas waktu pembayaran sejak checkout (jam)
    'payment_expiry_hours' => (int) env('PAYMENT_EXPIRY_HOURS', 24),

    // ---------- Ongkos kirim (dihitung dari berat dan zona jarak) ----------
    // ongkir = tarif dasar + (berat dibulatkan ke kg x tarif per kg) + tarif zona
    'shipping' => [
        'base_fee' => (int) env('SHIPPING_BASE_FEE', 5000),
        'per_kg' => (int) env('SHIPPING_PER_KG', 3000),

        // tarif tambahan berdasarkan jarak asal (toko) dan tujuan (pembeli)
        'zones' => [
            'same_city' => (int) env('SHIPPING_ZONE_SAME_CITY', 0),
            'same_province' => (int) env('SHIPPING_ZONE_SAME_PROVINCE', 5000),
            'same_island' => (int) env('SHIPPING_ZONE_SAME_ISLAND', 12000),
            'inter_island' => (int) env('SHIPPING_ZONE_INTER_ISLAND', 25000),
        ],

        // dipakai bila provinsi toko belum diisi (data lama)
        'fallback_zone' => env('SHIPPING_FALLBACK_ZONE', 'same_island'),
    ],

    // biaya admin yang dibayar pembeli, nominal tetap per transaksi (per toko). 0 = tidak ada
    'admin_fee' => (int) env('ADMIN_FEE', 2000),

    // komisi platform yang dipotong dari uang penjual (persen dari subtotal barang, tanpa ongkir)
    'commission_percent' => (float) env('COMMISSION_PERCENT', 2),

    // pembeli boleh mengajukan refund sampai N hari setelah barang diterima
    'refund_window_days' => (int) env('REFUND_WINDOW_DAYS', 3),

    // penjual harus menanggapi refund dalam N hari; lewat itu kasus otomatis naik ke admin
    'seller_response_days' => (int) env('SELLER_RESPONSE_DAYS', 2),

    // pesanan "dikirim" otomatis dianggap "diterima" setelah N hari bila pembeli tidak konfirmasi
    'auto_deliver_days' => (int) env('AUTO_DELIVER_DAYS', 7),

    'xendit' => [
        'secret_key' => env('XENDIT_SECRET_KEY'),
        'callback_token' => env('XENDIT_CALLBACK_TOKEN'),
        'base_url' => env('XENDIT_BASE_URL', 'https://api.xendit.co'),
        'api_version' => env('XENDIT_API_VERSION', '2024-11-11'),
        'simulate_enabled' => (bool) env('XENDIT_SIMULATE', false),

        'banks' => [
            'bca' => 'BCA_VIRTUAL_ACCOUNT',
            'bni' => 'BNI_VIRTUAL_ACCOUNT',
            'bri' => 'BRI_VIRTUAL_ACCOUNT',
            'mandiri' => 'MANDIRI_VIRTUAL_ACCOUNT',
        ],
    ],
];
