<?php

define('SRV_ROOT', 'http://localhost:3222');

// Root Directory of the project
define('ROOT', dirname(__DIR__));

// Aliases to prevent the usage of absolute paths

define('APP', ROOT . '/app');
define('CORE', ROOT . '/core');

// Configuration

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
