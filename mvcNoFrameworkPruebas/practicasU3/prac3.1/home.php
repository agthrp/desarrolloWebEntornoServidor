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
        // Recogemos, limpiamos y saneamos los datos del formulario
        $nombre = htmlspecialchars(trim($_POST["nombre"] ?? ""));
        $correo = htmlspecialchars(trim($_POST["correo"] ?? ""));
        $edad = htmlspecialchars(trim($_POST["edad"] ?? ""));

        // Comprobamos que ningún campo esté vacío
        if ($nombre == "" || $correo == "" || $edad == "") {
            echo "<p><strong>Error:</strong> debe rellenar todos los campos del formulario.</p>";
            echo "<a href='index.php'>Volver al formulario</a>";
        } else {
            echo "<p>Bienvenido, $nombre</p>";
            echo "<p>Con correo, $correo</p>";
            echo "<p>Tienes $edad años.</p>";
            echo "<a href='final.php?nombre=$nombre'>Salir</a>";
        }
    ?>
</body>
</html>
