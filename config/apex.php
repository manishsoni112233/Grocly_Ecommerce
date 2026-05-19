<?php

return [
    /*
    |--------------------------------------------------------------------------
    | APEX Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Oracle APEX integration with Grocly application
    |
    */

    // APEX instance URL
    'url' => env('APEX_URL', 'https://localhost:8443/ords'),

    // APEX Workspace name (for new URL format)
    'workspace' => env('APEX_WORKSPACE', 'grocly_admin'),

    // APEX Workspace ID
    'workspace_id' => env('APEX_WORKSPACE_ID', '155618089501940255429'),

    // Admin Dashboard Application ID (old format) - Application 100
    'admin_app_id' => env('APEX_ADMIN_APP_ID', '100'),

    // Admin Dashboard Application Alias (new format)
    'admin_app_alias' => env('APEX_ADMIN_APP_ALIAS', 'GROCLY-APP'),

    // Trader Report Application ID
    'trader_app_id' => env('APEX_TRADER_APP_ID', null),

    // Trader Application Alias
    'trader_app_alias' => env('APEX_TRADER_APP_ALIAS', 'grocly102'),

    // Session prefix for APEX links
    'session_var' => env('APEX_SESSION', '&APP_SESSION.'),

    // Pages mapping for Application 100
    'pages' => [
        'home' => 1,                   // Home/Dashboard
        'analytics' => 2,              // Analytics (Trader dashboard)
        'customers' => 3,              // Customer Management
        'traders' => 4,                // Trader Management
        'products' => 5,               // Listed Products
        'orders' => 6,                 // List of Orders
        'reviews' => 7,                // Product Reviews
        'collection_slots' => 8,       // Collection Schedule
        'shophub' => 9,                // ShopHub
        'shop_gallery' => 11,          // Shop Gallery
        'login' => 9999,               // Login Page
    ],

    // Enable SSO (Single Sign-On)
    'sso_enabled' => env('APEX_SSO_ENABLED', false),

    // SSO Configuration (if enabled)
    'sso' => [
        'shared_secret' => env('APEX_SSO_SHARED_SECRET', null),
        'logout_url' => env('APEX_SSO_LOGOUT_URL', null),
    ],

    // API Configuration
    'api' => [
        'enabled' => env('APEX_API_ENABLED', true),
        'base_url' => env('APEX_API_URL', null),
    ],
];
