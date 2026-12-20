<?php

namespace Core\Eyecandy;

class View {
    public function loadRouteContent(string $path): string|false {
        ob_start();
        require_once($path);
        return ob_get_clean();
    }

    // Generate a single layout my merging all of the layouts
    // the last slot will be replaced by the content

    public function loadLayoutContent(): string|false {
        return $this->loadRouteContent(getRoutePath('layout'));
    }

    public function renderRoute(string $routeName): string|false {
        $content = $this->loadRouteContent(getRoutePath($routeName));
        $layout = $this->loadLayoutContent();

        if ($content === false || $layout === false) {
            return false;
        }

        return str_replace('{{ slot }}', $content, $layout);
    }
}
