<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cache Configuration untuk Optimisasi
    |--------------------------------------------------------------------------
    |
    | Konfigurasi cache untuk meningkatkan performa aplikasi
    |
    */

    'dashboard_stats' => [
        'ttl' => 300, // 5 menit
        'key_prefix' => 'dashboard_stats_user_',
    ],

    'recent_letters' => [
        'ttl' => 120, // 2 menit
        'key_prefix' => 'recent_letters_user_',
    ],

    'active_users' => [
        'ttl' => 600, // 10 menit
        'key_prefix' => 'active_users',
    ],

    'user_letters' => [
        'ttl' => 300, // 5 menit
        'key_prefix' => 'user_letters_',
    ],

    'companies' => [
        'ttl' => 1800, // 30 menit
        'key_prefix' => 'all_companies',
    ],

    'superadmin_stats' => [
        'ttl' => 300, // 5 menit
        'key_prefix' => 'superadmin_stats',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Tags untuk Invalidation
    |--------------------------------------------------------------------------
    |
    | Tag untuk memudahkan invalidation cache
    |
    */

    'tags' => [
        'users' => 'users',
        'letters' => 'letters',
        'dispositions' => 'dispositions',
        'companies' => 'companies',
        'settings' => 'settings',
    ],
];
