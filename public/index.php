<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$basePath = __DIR__;

$paths = [
    $basePath.'/../vendor/autoload.php',
    $basePath.'/vendor/autoload.php',
    dirname($basePath, 2).'/vendor/autoload.php',
];

$vendorFound = false;
foreach ($paths as $path) {
    if (file_exists($path)) {
        require $path;
        $vendorFound = true;
        break;
    }
}

if (!$vendorFound) {
    http_response_code(500);
    echo 'System Error: Vendor autoload not found.';
    exit(1);
}

$appPath = null;
foreach ([$basePath.'/../bootstrap/app.php', $basePath.'/bootstrap/app.php', dirname($basePath, 2).'/bootstrap/app.php'] as $p) {
    if (file_exists($p)) {
        $appPath = $p;
        break;
    }
}

if (!$appPath) {
    http_response_code(500);
    echo 'System Error: Bootstrap app not found.';
    exit(1);
}

if (file_exists($maintenance = dirname($appPath).'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

$app = require_once $appPath;

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
