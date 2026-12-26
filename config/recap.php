<?php

return [
    'year' => 2026,
    'start_date' => '2026-01-01',
    'end_date' => '2026-12-31',
    'timezone' => 'Asia/Jakarta',

    // Batas foto yang ditampilkan dalam slideshow agar tetap cepat di perangkat mobile
    'max_photos' => 12,

    // Konfigurasi provider AI untuk Scene Predikat & Apresiasi (opsional; fallback otomatis jika kosong/gagal)
    // Provider yang didukung: 'auto', 'gemini', 'openai', 'groq', 'none'
    'ai' => [
        'provider' => env('RECAP_AI_PROVIDER', 'auto'),
        'api_key' => env('RECAP_AI_API_KEY'),
        'model' => env('RECAP_AI_MODEL'),
        'endpoint' => env('RECAP_AI_ENDPOINT'),
        'timeout' => (int) env('RECAP_AI_TIMEOUT', 12),
        'connect_timeout' => (int) env('RECAP_AI_CONNECT_TIMEOUT', 5),
        'cache_hours' => (int) env('RECAP_AI_CACHE_HOURS', 24),
    ],
];
