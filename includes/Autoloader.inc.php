<?php
spl_autoload_register('myAutoloader');

function myAutoloader($className)
{
    $extension = '.class.php';

    // Get the directory where this autoloader file is located (includes folder)
    $autoloaderDir = __DIR__;

    // Go up one level to the project root, then into classes folder
    $classesPath = dirname($autoloaderDir) . '/classes/';
    $fullPath = $classesPath . $className . $extension;

    if (!file_exists($fullPath)) {
        return false;
    }

    require_once $fullPath;
}
