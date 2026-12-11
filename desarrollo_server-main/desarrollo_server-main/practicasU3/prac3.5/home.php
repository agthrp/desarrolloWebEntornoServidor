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
    // Todos los mensajes de error se guardan aquí para mostrarlos juntos
    $errores = [];

    // Recogemos y limpiamos los datos del formulario
    $nombre = htmlspecialchars(trim($_POST["nombre"] ?? ""));
    $categoria = htmlspecialchars(trim($_POST["categoria"] ?? ""));
    $precio = trim($_POST["precio"] ?? "");
    $unidades = trim($_POST["unidades"] ?? "");

    // 1. Ningún campo puede estar vacío
    if ($nombre == "" || $categoria == "" || $precio == "" || $unidades == "") {
        $errores[] = "Debe rellenar todos los campos.";
    }

    // 2. El precio debe ser numérico y mayor que cero
    if ($precio != "" && (!is_numeric($precio) || $precio <= 0)) {
        $errores[] = "El precio debe ser un valor numérico mayor que cero.";
    }

    // 3. Las unidades deben ser numéricas y mayores que cero
    if ($unidades != "" && (!is_numeric($unidades) || $unidades <= 0)) {
        $errores[] = "Las unidades deben ser un valor numérico mayor que cero.";
    }

    if (count($errores) > 0) {
        echo "<p><strong>No se ha podido dar de alta el producto:</strong></p>";
        echo "<ul>";
        foreach ($errores as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<a href='index.php'>Volver al formulario</a>";
    } else {
        // Cálculo del precio final con IVA del 21 %
        $iva = 21;
        $precioFinal = $precio * (1 + $iva / 100);

        echo "<p>Producto dado de alta correctamente</p>";
        echo "<p>Nombre: $nombre</p>";
        echo "<p>Categoría: $categoria</p>";
        echo "<p>Precio sin IVA: " . number_format($precio, 2, ',', '.') . " €</p>";
        echo "<p>Precio final con IVA ($iva %): " . number_format($precioFinal, 2, ',', '.') . " €</p>";
        echo "<p>Unidades en stock: $unidades</p>";

        if ($unidades < 5) {
            echo "<p><strong>Quedan pocas unidades</strong></p>";
        }

        echo "<a href='final.php?nombre=$nombre'>Salir</a>";
    }
    ?>
</body>

</html>
