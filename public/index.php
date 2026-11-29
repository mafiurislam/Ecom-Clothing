<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Self-healing environment and directory bootstrapper for Hostinger & Shared Hosting
(function () {
    $baseDir = dirname(__DIR__);

    // 1. Ensure .env exists with valid APP_KEY
    $envFile = $baseDir . '/.env';
    $envExample = $baseDir . '/.env.example';
    if (!file_exists($envFile) && file_exists($envExample)) {
        @copy($envExample, $envFile);
    }

    if (file_exists($envFile)) {
        $envContent = (string) @file_get_contents($envFile);
        if (strpos($envContent, 'APP_KEY=') === false || preg_match('/^APP_KEY=\s*$/m', $envContent)) {
            $key = 'base64:' . base64_encode(random_bytes(32));
            if (strpos($envContent, 'APP_KEY=') !== false) {
                $envContent = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $key, $envContent);
            } else {
                $envContent .= "\nAPP_KEY=" . $key . "\n";
            }
            @file_put_contents($envFile, $envContent);
        }
    }

    // 2. Ensure storage and bootstrap directories exist with write permissions
    $dirs = [
        $baseDir . '/storage/framework/views',
        $baseDir . '/storage/framework/cache/data',
        $baseDir . '/storage/framework/sessions',
        $baseDir . '/storage/logs',
        $baseDir . '/bootstrap/cache',
        $baseDir . '/database',
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    // 3. Ensure SQLite database file exists and is writable
    $sqliteFile = $baseDir . '/database/database.sqlite';
    if (!file_exists($sqliteFile)) {
        @file_put_contents($sqliteFile, '');
    }
    if (file_exists($sqliteFile)) {
        @chmod($sqliteFile, 0664);
    }
})();

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
