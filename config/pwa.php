<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Would you like the install button to appear on all pages?
      Set true/false
    |--------------------------------------------------------------------------
    */

    'install-button' => false,

    /*
    |--------------------------------------------------------------------------
    | PWA Manifest Configuration
    |--------------------------------------------------------------------------
    |  php artisan erag:update-manifest
    */

    'manifest' => [
        'name' => 'UCC IT Portal',
        'short_name' => 'IT Portal',
        'background_color' => '#f8fbff',
        'display' => 'standalone',
        'description' => 'Course catalogue and resources for the UCC Information Technology Department.',
        'theme_color' => '#082a55',
        'id' => '/',
        'scope' => '/',
        'icons' => [
            [
                'src' => '/images/pwa-512.png',
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
            [
                'src' => '/images/pwa-192.png',
                'sizes' => '192x192',
                'type' => 'image/png',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Debug Configuration
    |--------------------------------------------------------------------------
    | Toggles the application's debug mode based on the environment variable
    */

    'debug' => env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Livewire Integration
    |--------------------------------------------------------------------------
    | Set to true if you're using Livewire in your application to enable
    | Livewire-specific PWA optimizations or features.
    */

    'livewire-app' => false,
];
