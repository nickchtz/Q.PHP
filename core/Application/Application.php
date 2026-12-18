<?php

namespace Core\Application;

use Core\Http\Response;
use Core\Router\Router;

class Application {
    public Response $response;
    public Router $router;

    public function __construct() {
        $this->response = new Response;
        $this->router = new Router($this->response);
    }
}
