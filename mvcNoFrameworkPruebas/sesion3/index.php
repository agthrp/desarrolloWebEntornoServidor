<?php
    // El bloque que arranca la sesión siempre debe estar al comienzo del fichero
    session_start();

    if (isset($_SESSION['usuario']) && isset($_SESSION['contraseña'])) {
        $usuario = $_SESSION["usuario"];
    } else {
        header("Location: login.html");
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
</body>
</html> 