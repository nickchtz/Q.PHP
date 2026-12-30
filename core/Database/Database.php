<?php

namespace Core\Database;

class Database {
    private ?\PDO $instance = null;

    public function __construct(private array $config) {
        if ($this->instance === null) {
            $this->instance = new \PDO($config['DSN'], $config['USERNAME'], $config['PASSWORD']);
            $this->instance->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        }
    }

    public function query(string $query, array $data = []){
        $stmt = $this->instance->prepare($query);

        if (!$stmt->execute($data)) {
            return false;
        }

        if($stmt->columnCount() > 0) {
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        }

        return true;
    }

    public function getRow(string $query, array $data = []) {
        $result = $this->query($query, $data);

        if(!is_array($result) || count($result) === 0) {
            return false;
        }

        return $result[0];
    }
}
