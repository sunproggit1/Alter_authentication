<?php

require_once __DIR__ . '/env.php';

$env = load_env();

return [
    'db_host' => $env['DB_HOST'] ?? 'localhost',
    'db_port' => $env['DB_PORT'] ?? '5432',
    'db_name' => $env['DB_NAME'] ?? 'postgres',
    'db_user' => $env['DB_USER'] ?? 'postgres',
    'db_password' => $env['DB_PASSWORD'] ?? $env['DB_PASS'] ?? '',
    'app_url' => $env['APP_URL'] ?? '',
];
