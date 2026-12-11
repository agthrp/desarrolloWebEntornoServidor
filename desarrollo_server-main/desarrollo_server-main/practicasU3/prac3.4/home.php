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
    $errores = array();

    $nombre = htmlspecialchars(trim($_POST["nombre"]));
    $correo = htmlspecialchars(trim($_POST["correo"]));
    $motivo = htmlspecialchars(trim($_POST["motivo"]));
    $mensaje = htmlspecialchars(trim($_POST["mensaje"]));

    if ($nombre == "" || $correo == "" || $motivo == "" || $mensaje == "") {
        $errores[] = "Debe rellenar todos los campos.";
    }

    if ($correo != "" && filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
        $errores[] = "El correo no tiene un formato válido.";
    }

    if ($mensaje != "" && mb_strlen($mensaje) < 20) {
        $errores[] = "El mensaje debe tener al menos 20 caracteres.";
    }

    if (count($errores) > 0) {
        echo "<p>No se ha podido enviar la consulta:</p>";
        echo "<ul>";
        foreach ($errores as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<a href='index.php'>Volver al formulario</a>";
    } else {
        echo "<p>Hemos recibido tu consulta. Te responderemos en un plazo de 48 horas</p>";
        echo "<p>Nombre: $nombre</p>";
        echo "<p>Correo: $correo</p>";
        echo "<p>Motivo: $motivo</p>";
        echo "<p>Mensaje: $mensaje</p>";

        if ($motivo == "Reclamación") {
            echo "<p>Tu reclamación tiene prioridad alta</p>";
        }

        echo "<a href='final.php?nombre=$nombre'>Salir</a>";
    }
    ?>
</body>

</html>
