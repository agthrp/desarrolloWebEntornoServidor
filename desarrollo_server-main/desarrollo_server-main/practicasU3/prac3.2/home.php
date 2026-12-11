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
    $telefono = htmlspecialchars(trim($_POST["telefono"] ?? ""));
    $fecha = trim($_POST["fecha"] ?? "");
    $numcomensales = trim($_POST["numcomensales"] ?? "");

    // Comprobamos que ningún campo esté vacío
    if ($nombre == "" || $telefono == "" || $fecha == "" || $numcomensales == "") {
        echo "<p><strong>Error:</strong> debe rellenar todos los campos del formulario.</p>";
        echo "<a href='index.php'>Volver al formulario</a>";
    } elseif ($numcomensales < 1 || $numcomensales > 10) {
        // El número de comensales debe estar entre 1 y 10
        echo "<p><strong>Error:</strong> el número de comensales debe ser un número entre 1 y 10.</p>";
        echo "<a href='index.php'>Volver al formulario</a>";
    } elseif (($objetoFecha = date_create($fecha)) === false) {
        echo "<p><strong>Error:</strong> la fecha indicada no es válida.</p>";
        echo "<a href='index.php'>Volver al formulario</a>";
    } else {
        // Convertimos la fecha (AAAA-MM-DD) al formato día/mes/año
        $fechaFormateada = $objetoFecha->format("d/m/Y");

        echo "<p>Gracias, $nombre. Tu mesa para $numcomensales personas estará reservada para el $fechaFormateada.</p>";
        echo "<p>Teléfono de contacto: $telefono</p>";
        echo "<a href='final.php?nombre=$nombre'>Salir</a>";
    }
    ?>
</body>

</html>
