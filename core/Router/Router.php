<?php

namespace Core\Router;

class Router {

    private function getActiveRoute():string {
        $REQUEST_URI = $_SERVER['REQUEST_URI'];
        $REQUEST_URI = substr($REQUEST_URI, 1);

        $route = !empty($REQUEST_URI) ? $REQUEST_URI : CONFIG['DEFAULT_ROUTE'];
        return $route;
    }

    public function loadRoute() {

    }

    public function dispatch() {
        $route = $this->getActiveRoute();

        require_once($route);
    }
}
