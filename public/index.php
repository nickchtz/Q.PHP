<?php

define('SRV_ROOT', 'http://localhost:3000');

// Root Directory of the project
define('ROOT', dirname(__DIR__));

// Aliases to prevent the usage of absolute paths

define('APP', ROOT . '/app');
define('CORE', ROOT . '/core');

// Configuration

const CONFIG = [
    'DEFAULT_ROUTE' => 'home'
];

require_once(CORE . '/init.php');

// Initializing the app

$App = new Core\Application\Application;
$App->router->dispatch();
