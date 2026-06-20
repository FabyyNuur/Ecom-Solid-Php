<?php

spl_autoload_register(function (string $class): void {
    $prefix = 'SmartHome\\';
    $baseDir = __DIR__ . '/src/SmartHome/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
