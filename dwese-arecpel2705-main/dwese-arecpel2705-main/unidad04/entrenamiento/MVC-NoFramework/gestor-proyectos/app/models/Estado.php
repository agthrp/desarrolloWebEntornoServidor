<?php

require_once __DIR__ . '/../../config/database.php';

class Estado
{
    protected $pdo;

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM estados");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM estados WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nombre)
    {
        $stmt = $this->pdo->prepare("INSERT INTO estados(nombre) VALUES (?)");
        $stmt->execute([$nombre]);
    }

    
}