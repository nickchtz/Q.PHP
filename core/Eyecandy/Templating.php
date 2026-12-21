<?php

namespace Core\Eyecandy;

class Templating {
    public function parseVariables (string $page): string{

        $variables = preg_match_all('/\{\{ *[a-zA-Z0-9_]* \}\}/', $page, $variablesMatches);

        print_r($variablesMatches);

        return $page;
    }
}
