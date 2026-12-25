<?php

$envOrigins = array_values(array_filter(array_map(
    static fn ($o) => rtrim(trim($o), '/'),
    explode(',', (string) env('CORS_ALLOWED_ORIGINS', ''))
), static fn ($o) => $o !== '' && $o !== '*'));

$defaultOrigins = array_filter([
    rtrim((string) env('APP_URL', ''), '/'),
    'https://lightcyan-weasel-711536.hostingersite.com',
    'https://search.google.com',
]);

$allowedPatterns = [];
if (env('APP_ENV', 'production') !== 'production') {
    $allowedPatterns[] = '#^https?://(localhost|127\.0\.0\.1)(:\d+)?$#';
}

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
    'allowed_origins' => array_values(array_unique(array_merge($defaultOrigins, $envOrigins))),
    'allowed_origins_patterns' => $allowedPatterns,
    'allowed_headers' => ['Content-Type', 'X-Requested-With', 'Authorization', 'X-CSRF-TOKEN', 'X-GSC-Sync-Token', 'Accept'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
