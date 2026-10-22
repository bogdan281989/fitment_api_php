<?php

declare(strict_types=1);

/**
 * Standalone PSR-4 autoloader for Fitment PHP SDK.
 *
 * Use this file if you are NOT using Composer autoloading:
 * require_once '/path/to/fitment-sdk/autoload.php';
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'Fitment\\';
    $baseDir = __DIR__ . '/src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
