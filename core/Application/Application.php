<?php

namespace Core\Application;

use Core\Router\Router;

class Application {
    public Router $router;

    public function __construct() {
        $this->router = new Router();
    }
}
