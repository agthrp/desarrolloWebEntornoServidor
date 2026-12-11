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
    // Guardamos aquí todos los mensajes de error para mostrarlos juntos
    $errores = [];

    // Recogemos y limpiamos los datos del formulario
    $nombre = trim($_POST["nombre"] ?? "");
    $apellidos = trim($_POST["apellidos"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $edad = trim($_POST["edad"] ?? "");

    // 1. Ningún campo puede estar vacío
    if ($nombre == "") {
        $errores[] = "El nombre es obligatorio.";
    }
    if ($apellidos == "") {
        $errores[] = "Los apellidos son obligatorios.";
    }
    if ($correo == "") {
        $errores[] = "El correo electrónico es obligatorio.";
    }
    if ($edad == "") {
        $errores[] = "La edad es obligatoria.";
    }

    // 2. El correo debe tener un formato válido (filter_var)
    if ($correo != "" && filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
        $errores[] = "El correo electrónico no tiene un formato válido.";
    }

    // 3. La edad debe ser un número entero
    if ($edad != "" && filter_var($edad, FILTER_VALIDATE_INT) === false) {
        $errores[] = "La edad debe ser un número entero.";
    }

    // 4. El alumno debe ser mayor de edad (18 años o más)
    if ($edad != "" && filter_var($edad, FILTER_VALIDATE_INT) !== false && $edad < 18) {
        $errores[] = "Debes ser mayor de edad (18 años o más) para inscribirte.";
    }

    // Saneamos los datos solo cuando ya no hay errores
    $nombre = htmlspecialchars($nombre);
    $apellidos = htmlspecialchars($apellidos);
    $correo = htmlspecialchars($correo);

    if (empty($errores)) {
        echo "<p>¡Bienvenido al curso, $nombre $apellidos!</p>";
        echo "<p>Con correo, $correo</p>";
        echo "<p>Tienes $edad años.</p>";
        echo "<a href='final.php?nombre=$nombre'>Salir</a>";
    } else {
        echo "<p><strong>No se ha podido completar la inscripción:</strong></p>";
        echo "<ul>";
        foreach ($errores as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<a href='index.php'>Volver al formulario</a>";
    }
    ?>
</body>

</html>
