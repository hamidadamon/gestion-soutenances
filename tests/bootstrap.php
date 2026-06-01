<?php
// tests/bootstrap.php
// Chargement automatique des classes pour les tests

session_start();

$dirs = [
    __DIR__ . '/../config',
    __DIR__ . '/../entities',
    __DIR__ . '/../services',
];

spl_autoload_register(function (string $class) use ($dirs): void {
    foreach ($dirs as $dir) {
        $file = $dir . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
