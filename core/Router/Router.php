<?php

namespace Core\Router;

use Core\Http\Response;

class Router {

    public function __construct(private Response $response) {
    }

    private function getRoutePath(string $routeName) {
        return APP . '/routes/' . $routeName . '.php';
    }

    private function getActiveRoute():string {
        $REQUEST_URI = $_SERVER['REQUEST_URI'];
        $REQUEST_URI = substr($REQUEST_URI, 1);

        $searchParamPos = strpos($REQUEST_URI, '?') ?? false;

        if($searchParamPos) {
            $REQUEST_URI = substr($REQUEST_URI, 0, $searchParamPos);
        }

        $route = !empty($REQUEST_URI) ? $REQUEST_URI : CONFIG['DEFAULT_ROUTE'];

        if (!file_exists($this->getRoutePath($route))) {
            $this->response->response_code(404);
            $route = 'not-found';
        }

        return $route;
    }

    public function loadRouteContent(string $path): string|false {
        ob_start();
        require_once($path);
        return ob_get_clean();
    }

    // This function will be refactored to support nested layouts

    public function loadLayoutContent(): string|false {
        return $this->loadRouteContent($this->getRoutePath('layout'));
    }

    public function renderRoute(string $routeName): string|false {
        $content = $this->loadRouteContent($this->getRoutePath($routeName));
        $layout = $this->loadLayoutContent();

        if ($content === false || $layout === false) {
            return false;
        }

        return str_replace('{{ slot }}', $content, $layout);
    }

    public function dispatch() {
        $route = $this->getActiveRoute();
        echo $this->renderRoute($route);
    }
}
