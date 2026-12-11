<?php

require_once __DIR__ . '/../../config/database.php';

class BaseModel {
    protected $pdo;

    public function __construct()
    {
        // Para acceder a la variable $pdo que está definida fuera de esta clase
        global $pdo;

        $this->pdo = $pdo;
    }
}