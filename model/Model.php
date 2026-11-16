<?php

abstract class Model{

    protected PDO $db;
    protected array $data = [];

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function __get(mixed $attr): mixed
    {
        return $this->data[$attr] ?? null;
    }

    public function __set(mixed $attr, mixed $value): void
    {
        $this->data[$attr] = $value;
    }
    
    public function __isset(mixed $attr): bool
    {
        return isset($this->data[$attr]);
    }
}