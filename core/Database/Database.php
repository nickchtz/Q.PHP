<?php

namespace Core\Database;

class Database {
    public function __construct(private array $config) {
        dd($config);
    }
}
