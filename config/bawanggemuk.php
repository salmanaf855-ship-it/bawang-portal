<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas Brand
    |--------------------------------------------------------------------------
    */
    'name'          => 'Bawang Gemuk',
    'tagline'       => 'Mitra Bawang Merah',
    'description'   => 'Mitra perdagangan bawang merah, penyediaan benih, dan kemitraan petani.',

    /*
    |--------------------------------------------------------------------------
    | Kontak
    |--------------------------------------------------------------------------
    */
    'whatsapp_number' => env('BAWANG_WHATSAPP_NUMBER', '6285800844987'),  // ← WAJIB (format 62xxx, tanpa +/spasi/-)
    'whatsapp_url'    => env('BAWANG_WHATSAPP_URL', 'https://wa.me/6285800844987'),
    'whatsapp_text'   => env('BAWANG_WHATSAPP_TEXT', 'Halo Bawang Gemuk, saya mau tanya...'),
    'email'           => env('BAWANG_EMAIL', 'info@bawanggemuk.id'),
    'phone'           => env('BAWANG_PHONE', '+62 858-0084-4987'),
    'address'         => env('BAWANG_ADDRESS', 'Ponorogo, Jawa Timur, Indonesia'),

    /*
    |--------------------------------------------------------------------------
    | Lokasi
    |--------------------------------------------------------------------------
    */
    'business_address' => env('BAWANG_BUSINESS_ADDRESS', 'Ponorogo, Jawa Timur, Indonesia'),
    'maps_url'         => env('BAWANG_MAPS_URL', 'https://maps.google.com/?q=Ponorogo,Jawa+Timur'),

    /*
    |--------------------------------------------------------------------------
    | Media Sosial
    |--------------------------------------------------------------------------
    */
    'social' => [
        'instagram' => env('BAWANG_INSTAGRAM', 'https://instagram.com/bawanggemuk'),
        'facebook'  => env('BAWANG_FACEBOOK',  'https://facebook.com/bawanggemuk'),
        'tiktok'    => env('BAWANG_TIKTOK',    'https://tiktok.com/@bawanggemuk'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Wilayah Distribusi
    |--------------------------------------------------------------------------
    */
    'cities' => [
        'Solo',
        'Semarang',
        'Yogyakarta',
        'Wonogiri',
        'Malang',
        'Surabaya',
        'Jakarta',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tahun Berdiri
    |--------------------------------------------------------------------------
    */
    'founded_year' => 2018,

];