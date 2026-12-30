<?php

spl_autoload_register(function($className) {
    $classFile = ROOT . '/' . $className . '.php';

    if(file_exists($classFile)) {
        require_once $classFile;
    }
});

require_once CORE . '/Helpers/route_helpers.php';
require_once CORE . '/Helpers/debug_helpers.php';
