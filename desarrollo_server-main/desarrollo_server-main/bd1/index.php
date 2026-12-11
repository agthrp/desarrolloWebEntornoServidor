<?php
// El bloque que arranca la sesión siempre debe estar al comienzo del fichero
session_start();

if (isset($_SESSION['usuario']) && isset($_SESSION['contraseña'])) {
    $usuario = $_SESSION["usuario"];
} else {
    header("Location: login.html");
    exit;
}

require_once 'datos.php';

// $dsn = "pgsql:host=$host;port=$port;dbname=$db;user=$user;password=$pass";
$dsn = "mysql:host=db;port=3006;dbname=gestor_tareas";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, "usuario1234", "pAss1234?", $options);

    $stmt = $pdo->query("SELECT * FROM Producto");

    
/*
    while ($row = $stmt->fetch()) {
        echo $row['id'] . "-";
        echo $row['Codigo'] . "-";
        echo $row['Nombre'] . "-";
        echo $row['Precio'] . "<br>";
    }
*/

    /*
    $sql = "INSERT INTO usuarios (id, Codigo, Nombre, Precio) VALUES (:id, :Codigo, :Nombre, :Precio)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => '4',
        'Codigo' => 'AB004',
        'Nombre' => 'Hub usb',
        'Precio' => '7'
        ]);
*/
} catch (\PDOException $e) {
    echo "KkkkkkkkkkOOOOOOOOOOO";

    //echo $e->getMessage();
    //throw new \PDOException($e->getMessage(), (int) $e->getCode());
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>

<body>
    <h1>*******************</h1>
    <!-- Bloque especial para pnar variavles -->
    <<p>Bienvenido/a, <?= $usuario ?> !!!</p>
        <a href="logout.php">Cerrar sesión</a>
        <table border="1" cellpadding="5">
                <?php while ($row = $stmt->fetch()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row["id"]) ?></td>
                        <td><?= $row["id"] ?></td>
                        <td><?= $row["Codigo"] ?></td>
                        <td><?= $row["Nombre"] ?></td>
                        <td><?= $row["Precio"] ?></td>
                    </tr>
                <?php endwhile; ?>


            <tr>
                <td><?= $usuarios["antonio"]["nombre"] ?></td>
                <td>h2</td>
            </tr>
            <tr>
                <td><?= $usuarios["maria"]["nombre"] ?></td>
                <td>h4</td>
            </tr>
        </table>
</body>

</html>