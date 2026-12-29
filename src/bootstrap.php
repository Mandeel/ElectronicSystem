<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Database;

$basePath = dirname(__DIR__);

spl_autoload_register(function (string $class) use ($basePath): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = $basePath . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

Config::load(require $basePath . '/config/app.php');

if (!is_dir(Config::get('upload_path'))) {
    mkdir(Config::get('upload_path'), 0775, true);
}

// Creates storage/database.sqlite from database/schema.sql on first run.
Database::conn();
