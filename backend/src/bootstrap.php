<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    $dotenv = Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->safeLoad();
}

$_ENV['APP_ENV'] ??= 'production';
$_ENV['APP_DEBUG'] ??= 'false';
$_ENV['APP_TIMEZONE'] ??= 'UTC';

date_default_timezone_set($_ENV['APP_TIMEZONE']);
