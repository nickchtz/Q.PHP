<?php

// Autoload Helpers

$helpers = scandir(CORE . '/helpers');
$helpers = array_diff($helpers, ['.', '..']);


foreach ($helpers as $helper) {
    require_once(CORE . "/helpers/$helper");
}
