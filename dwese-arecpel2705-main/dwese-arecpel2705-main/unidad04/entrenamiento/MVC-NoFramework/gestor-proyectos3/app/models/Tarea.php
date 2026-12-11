<?php

class Tarea
{

    public function  getByUsuario($usuario_id)
    {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->prepare("SELECT * FROM tareas WHERE usuario_id = ?");
        $stmt->execute([$usuario_id]);

        // lista de tareas
        return $stmt->fetchAll();
    }
    public function  getAll()
    {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->query("SELECT * FROM tareas");

        // lista de tareas
        return $stmt->fetchAll();
    }

    public function create($nombre, $estado)
    {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->prepare("INSERT INTO tareas(nombre, estado) 
        VALUES (?, ?)");

        // lista de tareas
        $stmt->execute([$nombre, $estado]);
    }

    public function find($id) {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->prepare("SELECT * FROM tareas WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function update($id, $nombre, $estado)
    {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->prepare("UPDATE tareas
        SET nombre = ?, estado = ?
        WHERE id = ?");

        $stmt->execute([$nombre, $estado, $id]);
    }

    public function delete($id){
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->prepare("DELETE * FROM tareas WHERE id = ?");
        $stmt->execute([$id]);
    }
}


