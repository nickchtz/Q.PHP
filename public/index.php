<?php

// Root Directory of the project

define('ROOT', dirname(__DIR__));

// Aliases to prevent the usage of absolute paths

define('APP', ROOT . '/app');
define('CORE', ROOT . '/core');

const DEFAULT_ROUTE = 'home';

require_once(CORE . '/init.php');
