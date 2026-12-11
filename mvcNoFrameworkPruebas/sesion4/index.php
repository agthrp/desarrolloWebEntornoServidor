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
        <?php foreach ($usuarios as $fila): ?>
            <?php if ($fila["apelldios"] === "si"): ?>
            <tr>
            <td><?= $fila["nombre"] ?></td>
            <td><?= $fila["apellidos"] ?></td>
        </tr>
        <?php endif; ?>
        <?php endforeach; ?>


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