<?php

declare(strict_types=1);

// XoopsModules\Toolshed\Tool is in src/Tool.php.
spl_autoload_register(static function (string $class): void {
    $prefix = 'XoopsModules\\Toolshed\\';
    $file   = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (str_starts_with($class, $prefix) && is_file($file)) {
        require $file;
    }
});
