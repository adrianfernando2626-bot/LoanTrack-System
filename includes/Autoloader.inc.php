<?php
// In your main index.php or config file

spl_autoload_register('myAutoloader');

function myAutoloader($className)
{
    $path = '../classes/';
    $extension = '.class.php';
    $fullPath = $path . $className . $extension;

    if (!file_exists($fullPath)) {
        return false;
    }

    require_once $fullPath;
}
