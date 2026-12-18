<?php

namespace Core\Router;

class Router {

    private function getRoutePath(string $routeName) {
        return APP . '/routes/' . $routeName . '.php';
    }

    private function getActiveRoute():string {
        $REQUEST_URI = $_SERVER['REQUEST_URI'];
        $REQUEST_URI = substr($REQUEST_URI, 1);

        $route = !empty($REQUEST_URI) ? $REQUEST_URI : CONFIG['DEFAULT_ROUTE'];
        return $route;
    }

    public function renderRoute(string $routeName): string|false{
        $routePath = $this->getRoutePath($routeName);

        if(!file_exists($routePath)) {
            $routePath = $this->getRoutePath('not-found');
        }

        ob_start();
        require_once($routePath);
        return ob_get_clean();
    }

    public function dispatch() {
        $route = $this->getActiveRoute();
        echo $this->renderRoute($route);
    }
}
