<?php

namespace Core\Eyecandy;

class Templating {
    private function escapeVariable (string $variable) : string {
        return htmlspecialchars($variable);
    }

    public function parseVariables (string $page, array $variables = []): string{
        preg_match_all('/\{\{ *([a-zA-Z0-9_]+) *\}\}/', $page, $variablesMatches);

        foreach ($variablesMatches[0] as $index => $placeholder) {
            $name = $variablesMatches[1][$index];

            $variableExists = isset($variables[$name]) ? true : false;

            if(!$variableExists) {
                continue;
            }

            $safeVariable = $this->escapeVariable($variables[$name]);
            $page = str_replace($placeholder, $safeVariable, $page);
        }

        return $page;
    }
}
