<?php

require_once __DIR__ . '/BaseModel.php';

class Usuario extends BaseModel {
    
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM usuarios");

        // lista de usuarios
        return $stmt->fetchAll();
    }

    public function findByUserPassword($user, $password)
    {
        $stmt = $this->pdo->prepare("SELECT u.id, u.user, u.passwd, u.rol_id FROM usuarios u WHERE u.user=? AND u.passwd=?");

        $stmt->execute([$user, $password]);
        return $stmt->fetch();
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT u.id, u.user, u.passwd, u.rol_id FROM usuarios u WHERE u.id=?");

        // Sólo una tarea
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($user, $passwd, $rol_id)
    {
        $stmt = $this->pdo->prepare("INSERT INTO usuarios(user, passwd, rol_id) 
        VALUES (?, ?, ?)");

        // lista de tareas
        $stmt->execute([$user, $passwd, $rol_id]);
    }

    public function update($id, $user, $passwd, $rol_id)
    {
        $stmt = $this->pdo->prepare("UPDATE usuarios SET user=?, passwd=?, rol_id=? WHERE id=?");

        // lista de tareas
        $stmt->execute([$user, $passwd, $rol_id, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id=?");
        
        $stmt->execute([$id]);
    }
}