<?php

namespace Core\Application;

use Core\Http\Response;
use Core\Router\Router;
use Core\Database\Database;
use Core\Eyecandy\Templating;
use Core\Eyecandy\View;

class Application {
    public Response $response;
    public Router $router;
    public Templating $templating;
    public View $view;

    public function __construct() {
        $this->response = new Response;
        $this->database = new Database(CONFIG['DATABASE']);
        $this->templating = new Templating;
        $this->view = new View;

        $this->router = new Router($this->response, $this->templating, $this->view);
    }
}
