<?php

spl_autoload_register(function($className) {
    $classFile = ROOT . '/' . $className . '.php';

    if(file_exists($classFile)) {
        require_once $classFile;
    }
});
