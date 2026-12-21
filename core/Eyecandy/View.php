<?php

namespace Core\Eyecandy;

use Core\Eyecandy\Templating;

class View {
    private array $viewData = [];

    public function getViewData():array {
        return $this->viewData;
    }

    public function loadRouteContent(string $path): string|false {
        ob_start();
        require_once($path);
        $this->viewData = $data ?? [];
        return ob_get_clean();
    }

    public function generateNestedLayout(array $layouts): string {
        $prerenderedNestedLayouts = [];

        foreach ($layouts as $layout) {
            ob_start();
            require $layout;
            $prerenderedNestedLayouts[] = ob_get_clean();
        }

        $renderedNestedLayout = '';

        foreach (array_reverse($prerenderedNestedLayouts) as $index => $prerenderedNestedLayout) {
            // The last prerendered layout does not get its slot replaced

            if ($index === 0) {
               $renderedNestedLayout = $prerenderedNestedLayout;
               continue;
            }

            $renderedNestedLayout = str_replace('{{ slot }}', $renderedNestedLayout, $prerenderedNestedLayout);
        }

        return $renderedNestedLayout;
    }

    public function renderRoute(string $routeName, array $layouts): string|false {
        $content = $this->loadRouteContent(getRoutePath($routeName));
        $layout = $this->generateNestedLayout($layouts);

        if ($content === false || $layout === false) {
            return false;
        }

        return str_replace('{{ slot }}', $content, $layout);
    }
}
