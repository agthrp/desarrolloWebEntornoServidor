<?php

class Tarea
{

    public function todas()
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

    public function crear($nombre, $estado)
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
        return $stmt->execute([$nombre, $estado]);
    }

    public function buscar($id)
    {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->prepare("SELECT * FROM tareas WHERE id = ?");
        $stmt->execute([$id]);

        // una tarea
        return $stmt->fetch();
    }

    public function editar($id, $nombre, $estado)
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

        return $stmt->execute([$nombre, $estado, $id]);
    }
}
