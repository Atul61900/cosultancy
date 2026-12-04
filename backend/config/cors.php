<?php

/**
 * Allowed SPA origins for cross-origin API calls.
 *
 * Only the Vite development servers are trusted by default. In production set
 * CORS_ALLOWED_ORIGINS to the comma separated list of real frontend origins
 * (for example "https://EDUCITY.example.com") and serve both the SPA and the
 * API from the same site whenever possible.
 *
 * Because credentialed requests are enabled, a production install that has not
 * configured an origin list must not fall back to the development origins.
 */
$configuredOrigins = trim((string) env('CORS_ALLOWED_ORIGINS', ''));
$isProduction = env('APP_ENV', 'production') === 'production';

$defaultOrigins = $isProduction
    ? ''
    : 'http://localhost:5173,http://127.0.0.1:5173,http://localhost:8000,http://127.0.0.1:8000';

$allowedOrigins = array_values(array_filter(array_map(
    static fn (string $origin): string => trim($origin),
    explode(',', $configuredOrigins !== '' ? $configuredOrigins : $defaultOrigins),
)));

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS)
    |--------------------------------------------------------------------------
    |
    | The frontend (Vite dev server on localhost:5173) calls the API on the
    | Laravel host (127.0.0.1:8000 / localhost:8000), so cross-origin cookies
    | are required for the Sanctum session based SPA authentication.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => $allowedOrigins,

    'allowed_origins_patterns' => [],

    // Only the headers the SPA and the administration panel actually send.
    'allowed_headers' => [
        'Accept',
        'Authorization',
        'Content-Type',
        'Origin',
        'X-CSRF-TOKEN',
        'X-Requested-With',
        'X-XSRF-TOKEN',
    ],

    'exposed_headers' => [],

    'max_age' => 3600,

    'supports_credentials' => true,

];
