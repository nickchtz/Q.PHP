<?php

define('SRV_ROOT', 'http://localhost:3222');

// Root Directory of the project
define('ROOT', dirname(__DIR__));

// Aliases to prevent the usage of absolute paths

define('APP', ROOT . '/app');
define('CORE', ROOT . '/core');

// Configuration

// This is a temporary fix, eventually I will add .env file support, lol
// Can't be bothered to deal with this at the moment

const CONFIG = [
    'DEFAULT_ROUTE' => 'home',
    'DATABASE' => [
        'DSN' => 'mysql:host=localhost;port=3306;dbname=qphp',
        'USERNAME' => 'root',
        'PASSWORD' => ''
    ]
];

require_once(CORE . '/init.php');

// Initializing the app

$App = new Core\Application\Application;
$App->router->dispatch();
