<?php
// Bloque inicial (con los datos)
$nombreClub = "Club de Lectura Entre Páginas";
$socia = "Carmen Ortiz";
$numero = "0157";
$fechaAlta = "15/09/2026";
$libroMes = "Los años de la marea";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Carné de socia</title>
</head>

<body>
    <?php
    echo "<h1>$nombreClub</h1>\n";
    echo "<p>Socia: $socia</p>\n";
    echo "<p>Número de socia: $numero</p>\n";
    echo "<p>Fecha de alta: $fechaAlta</p>\n";
    echo "<p>Libro del mes: $libroMes</p>\n";
    ?>
</body>

</html>