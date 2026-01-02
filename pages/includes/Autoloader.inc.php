<?php

spl_autoload_register(function ($class) {

    // Absolute path to /pages directory
    $baseDir = realpath(dirname(__DIR__));

    // Convert namespace to directory path
    $file = $baseDir . DIRECTORY_SEPARATOR
        . str_replace('\\', DIRECTORY_SEPARATOR, $class)
        . '.class.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
