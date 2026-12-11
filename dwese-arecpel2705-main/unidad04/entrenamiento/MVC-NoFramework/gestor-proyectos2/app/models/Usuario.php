<?php

class Usuario {

    public function todas()
    {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->query("SELECT * FROM usuarios");

        // lista de usus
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

        $stmt = $pdo->prepare("INSERT INTO usuarios(nombre, estado) 
        VALUES (?, ?)");

        // lista de susus
        return $stmt->execute([$nombre, $estado]);
    }
}