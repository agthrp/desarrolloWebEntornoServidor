<?php

$host='db';
$port='3306';
$dbname='gestor_proyectos';
$user='usuario1234';
$password='pAss1234?';

// Codificación en la comunicación con la base de datos
// UTF-8 multibyte (mejorado)
// Debe ir en consonancia con la codificación utilizada en la base de datos (CHARACTER SET utf8mb4) y los formularios (charset="UTF-8")
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = new PDO($dsn, $user, $password, $options);