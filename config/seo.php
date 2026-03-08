<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Site Identity
    |--------------------------------------------------------------------------
    */
    'site_name' => env('SEO_SITE_NAME', env('APP_NAME', 'Pecel Blitar')),
    'tagline' => env('SEO_TAGLINE', 'Cita Rasa Asli Jawa Timur'),
    'description' => env('SEO_DESCRIPTION', 'Pecel Blitar — sayur segar, bumbu kacang khas Blitar, halal & higienis. Pesan online, antar ke lokasi Anda.'),
    'keywords' => env('SEO_KEYWORDS', 'pecel blitar, nasi pecel, pecel jawa timur, pesan pecel online, bumbu kacang blitar, makanan tradisional'),
    'author' => env('SEO_AUTHOR', env('APP_OWNER', '')),
    'locale' => env('SEO_LOCALE', 'id_ID'),
    'url' => env('SEO_URL', env('APP_URL', '')),

    /*
    |--------------------------------------------------------------------------
    | Open Graph / Social Share
    |--------------------------------------------------------------------------
    */
    'og' => [
        'type' => env('SEO_OG_TYPE', 'website'),
        'image' => env('SEO_OG_IMAGE', '/assets/images/og-image.png'),   // 1200×630
        'twitter' => env('SEO_TWITTER_HANDLE', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Robots
    |--------------------------------------------------------------------------
    | "index, follow"   → normal public pages (landing)
    | "noindex, follow" → auth, dashboard (don't index admin UI)
    */
    'robots' => [
        'public' => env('SEO_ROBOTS_PUBLIC', 'index, follow'),
        'admin' => env('SEO_ROBOTS_ADMIN', 'noindex, follow'),
        'auth' => env('SEO_ROBOTS_AUTH', 'noindex, nofollow'),
    ],

    /*
    |--------------------------------------------------------------------------
    | JSON-LD — Restaurant / Local Business (landing page)
    |--------------------------------------------------------------------------
    */
    'jsonld' => [
        'enabled' => env('SEO_JSONLD_ENABLED', true),
        'type' => env('SEO_JSONLD_TYPE', 'Restaurant'),
        'name' => env('SEO_JSONLD_NAME', env('APP_NAME', 'Pecel Blitar')),
        'description' => env('SEO_JSONLD_DESC', 'Warung pecel autentik khas Blitar, Jawa Timur.'),
        'address' => env('SEO_JSONLD_ADDRESS', 'Blitar, Jawa Timur, Indonesia'),
        'telephone' => env('SEO_JSONLD_PHONE', ''),
        'opening_hours' => env('SEO_JSONLD_HOURS', 'Mo-Su 06:00-20:00'),
        'price_range' => env('SEO_JSONLD_PRICE', 'Rp 18.000 – Rp 95.000'),
        'cuisine' => env('SEO_JSONLD_CUISINE', 'Indonesian, Javanese'),
        'latitude' => env('SEO_JSONLD_LAT', '-8.0956'),
        'longitude' => env('SEO_JSONLD_LNG', '112.1659'),
    ],
];
