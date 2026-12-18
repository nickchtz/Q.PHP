<?php

namespace Core\Http;

class Response {
    public function response_code(int $status_code): void{
        http_response_code($status_code);
    }
}
