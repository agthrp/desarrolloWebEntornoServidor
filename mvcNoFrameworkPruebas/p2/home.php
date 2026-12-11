<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>*******************</h1>
    <?php
        $nombre = $_POST["nombre"];
        $apellidos = $_POST["apellidos"];
        $edad = $_POST["edad"];
        echo "<p>Bienvenido, $nombre $apellidos</p>";
        echo "<p>Tienes $edad años.</p>";
        echo "<a href='final.php?name=$nombre'>Salir</a>"
    ?>
</body>
</html> 