<?php

$rawAllowedOrigins = (string) env('WEBAUTHN_ALLOWED_ORIGINS', '');
$allowedOrigins = array_values(array_filter(array_map(
    static fn (string $origin): string => strtolower(rtrim(trim($origin), '/')),
    explode(',', $rawAllowedOrigins)
)));

return [

    /*
    |--------------------------------------------------------------------------
    | Relying Party Name
    |--------------------------------------------------------------------------
    |
    | Nama aplikasi yang ditampilkan oleh authenticator perangkat (Windows Hello,
    | Touch ID / Face ID, Passkeys Android) saat pendaftaran atau login.
    |
    */
    'rp_name' => env('WEBAUTHN_RP_NAME', 'WEBPKL - TATA RIKSA K-ONE'),

    /*
    |--------------------------------------------------------------------------
    | Relying Party ID (Opsional)
    |--------------------------------------------------------------------------
    |
    | Kosongkan (null) agar RP ID diturunkan secara dinamis dari host aplikasi
    | yang tervalidasi (mis. "localhost" di local, atau host dari APP_URL di
    | production). Jangan mengisi alamat IP, skema (http/https), atau port.
    |
    */
    'rp_id' => env('WEBAUTHN_RP_ID'),

    /*
    |--------------------------------------------------------------------------
    | Origin Eksplisit & Daftar Origin yang Diizinkan (Opsional)
    |--------------------------------------------------------------------------
    |
    | Kosongkan agar origin mengikuti APP_URL / host request aktual sesuai
    | environment. Di production wajib menggunakan HTTPS; HTTP hanya diizinkan
    | untuk localhost pada environment local/testing.
    |
    */
    'origin' => env('WEBAUTHN_ORIGIN'),

    'allowed_origins' => $allowedOrigins,

];
