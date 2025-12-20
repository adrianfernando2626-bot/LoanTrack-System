<?php

spl_autoload_register('myAutoloader');

function myAutoloader($className)
{
    // Get the directory where this autoloader file is located
    $baseDir = __DIR__;

    // Assuming your autoloader is in the root and classes folder is also in root
    $path = $baseDir . '/classes/';
    $extension = '.class.php';
    $fullPath = $path . $className . $extension;

    if (!file_exists($fullPath)) {
        return false;
    }

    require_once $fullPath;
}
