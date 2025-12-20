<?php
spl_autoload_register('myAutoloader');

function myAutoloader($className)
{
    $extension = '.class.php';

    // Get the directory where this autoloader file is located (includes folder)
    $autoloaderDir = __DIR__;

    // Go up one level to the project root, then into classes folder
    $classesPath = dirname($autoloaderDir) . '/classes/';

    // Try exact match first
    $fullPath = $classesPath . $className . $extension;

    if (!file_exists($fullPath)) {
        // Try case-insensitive search
        $files = glob($classesPath . '*' . $extension);
        foreach ($files as $file) {
            $fileName = basename($file, $extension);
            if (strcasecmp($fileName, $className) === 0) {
                require_once $file;
                return true;
            }
        }
        return false;
    }

    require_once $fullPath;
}
