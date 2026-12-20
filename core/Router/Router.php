<?php

namespace Core\Router;

use Core\Http\Response;
use Core\Eyecandy\Templating;
use Core\Eyecandy\View;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class Router {

    public function __construct(
        private Response $response,
        private Templating $templating,
        private View $view
    ) {
    }

    private function getActiveRoute():string {
        $REQUEST_URI = $_SERVER['REQUEST_URI'];
        $REQUEST_URI = substr($REQUEST_URI, 1);

        $searchParamPos = strpos($REQUEST_URI, '?') ?? false;

        if($searchParamPos) {
            $REQUEST_URI = substr($REQUEST_URI, 0, $searchParamPos);
        }

        $route = !empty($REQUEST_URI) ? $REQUEST_URI : CONFIG['DEFAULT_ROUTE'];

        if (!file_exists(getRoutePath($route))) {
            $this->response->response_code(404);
            $route = 'not-found';
        }

        return $route;
    }

    private function getLayouts(string $route): array {
        $routesFolder = realpath(APP . '/routes');
        $routePath = realpath(getRoutePath($route));

        $layouts = [];

        $dir = dirname($routePath);

        while(true) {
            $layout = $dir . '/layout.php';

            if(is_file($layout)) {
                $layouts[] = $layout;
            }

            if ($dir === $routesFolder) {
                break;
            }

            $parent = dirname($dir);

            if ($parent === $dir) {
               break;
            }

            $dir = $parent;
        }

        return array_reverse($layouts);
    }

    public function dispatch() {
        $route = $this->getActiveRoute();
        $layouts = $this->getLayouts($route);
        // $layout  = $this->view->
        //
        // No idea how to approachrendering the nensted layouts

    }
}
