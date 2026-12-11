<?php

class Usuario {
    public function getAll()
    {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->query("SELECT * FROM usuarios");

        // lista de usuarios
        return $stmt->fetchAll();
    }

    public function findByUserPassword($user, $password)
    {
        $dsn = "mysql:host=db;port=3306;dbname=gestor_proyectos";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

        $stmt = $pdo->prepare("SELECT u.id, u.user, u.passwd, u.rol_id FROM usuarios u WHERE u.user=? AND u.passwd=?");

        $stmt->execute([$user, $password]);
        return $stmt->fetch();
    }
}