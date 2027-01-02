<?php

$serverlessDefaults = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'LOG_CHANNEL' => 'stderr',
    'SESSION_DRIVER' => 'cookie',
    'SESSION_SECURE_COOKIE' => 'true',
    'CACHE_STORE' => 'database',
    'QUEUE_CONNECTION' => 'sync',
    'FILESYSTEM_DISK' => 'public',
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
];

foreach ($serverlessDefaults as $name => $value) {
    if (getenv($name) === false && ! array_key_exists($name, $_ENV) && ! array_key_exists($name, $_SERVER)) {
        putenv($name.'='.$value);
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}

if (getenv('APP_URL') === false) {
    $vercelHost = getenv('VERCEL_PROJECT_PRODUCTION_URL') ?: getenv('VERCEL_URL');

    if (is_string($vercelHost) && $vercelHost !== '') {
        $appUrl = 'https://'.preg_replace('#^https?://#', '', $vercelHost);
        putenv('APP_URL='.$appUrl);
        $_ENV['APP_URL'] = $appUrl;
        $_SERVER['APP_URL'] = $appUrl;
    }
}

$viewCompiledPath = getenv('VIEW_COMPILED_PATH');

if (is_string($viewCompiledPath) && $viewCompiledPath !== '' && ! is_dir($viewCompiledPath)) {
    @mkdir($viewCompiledPath, 0777, true);
}

require __DIR__.'/../public/index.php';
