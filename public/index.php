<?php

// Root Directory of the project

define('ROOT', dirname(__DIR__));

// Aliases to prevent the usage of absolute paths

define('APP', ROOT . '/app');
define('CORE', ROOT . '/core');

require_once(CORE . '/init.php');

$URL = $_SERVER['REQUEST_URI'];

function loadRoute(string $route):string|false{
    ob_start();
    require_once(APP . "/routes/$route.php" );
    return ob_get_clean();
}

echo loadRoute('page');
