<?php

return [
    // batas waktu pembayaran sejak checkout (jam)
    'payment_expiry_hours' => (int) env('PAYMENT_EXPIRY_HOURS', 24),

    // ongkir sementara: tarif per kg (dibulatkan ke atas, minimal 1 kg)
    'shipping_cost_per_kg' => (int) env('SHIPPING_COST_PER_KG', 10000),

    // biaya admin yang dibebankan ke pembeli (persen dari subtotal), 0 = tidak ada
    'admin_fee_percent' => (float) env('ADMIN_FEE_PERCENT', 0),

    // komisi platform yang dipotong dari penjual saat pencairan (persen dari subtotal barang), 0 = tidak ada
    'commission_percent' => (float) env('COMMISSION_PERCENT', 0),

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
