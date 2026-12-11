<?php
// Datos de ejemplo: más adelante vendrán de una base de datos.
$titulo = "La sombra del faro";
$autora = "Marta Ruiz";
$ejemplares = 3;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Municipal</title>
</head>
<body>
    <h1><?= $titulo ?></h1>
    <p>Autora: <?= $autora ?></p>
    <?php echo "<p>Ejemplares disponibles: $ejemplares</p>\n"; ?>
    <p>Horario de préstamo: de 10:00 a 14:00.</p>
</body>
</html>