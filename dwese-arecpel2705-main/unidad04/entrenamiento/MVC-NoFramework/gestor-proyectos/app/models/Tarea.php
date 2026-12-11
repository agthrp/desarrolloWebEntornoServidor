<?php

require_once __DIR__ . '/BaseModel.php';

class Tarea extends BaseModel
{
    public function getAll()
    {
        $stmt = $this->pdo->query("
            SELECT t.id, t.nombre, e.nombre AS estado
            FROM tareas t
            INNER JOIN estados e ON t.estado_id = e.id
        ");

        // lista de tareas
        return $stmt->fetchAll();
    }

    public function getByUsuario($usuario_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT t.id, t.nombre, e.nombre AS estado 
            FROM tareas t
            INNER JOIN estados e ON t.estado_id = e.id
            INNER JOIN usuarios u ON t.usuario_id = u.id
            WHERE u.id = ?
        ");

        // lista de tareas
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll();
    }    

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM tareas WHERE id=?");

        // Sólo una tarea
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($nombre, $estado, $usuario_id)
    {
        $stmt = $this->pdo->prepare("INSERT INTO tareas(nombre, estado, usuario_id) 
        VALUES (?, ?, ?)");

        // lista de tareas
        $stmt->execute([$nombre, $estado, $usuario_id]);
    }

    public function update($id, $nombre, $estado)
    {
        $stmt = $this->pdo->prepare("UPDATE tareas SET nombre=?, estado=? WHERE id=?");

        // lista de tareas
        $stmt->execute([$nombre, $estado, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tareas WHERE id=?");
        
        $stmt->execute([$id]);
    }
}