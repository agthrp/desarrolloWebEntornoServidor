<?php
$colegio = "CEIP Andalucía";
$fecha = "lunes 23/11/2026";
$primerPlato = "Lentejas con verduras";
$segundoPlato = "Merluza al horno con ensalada";
$postre = "Naranja";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú del comedor · <?= $colegio ?></title>
</head>
<body>
    <h1>Menú del <?= $fecha ?></h1>
    <ul>
        <li>Primer plato: <?= $primerPlato ?></li>
        <li>Segundo plato: <?= $segundoPlato ?></li>
        <li>Postre: <?= $postre ?></li>
    </ul>
    <?php echo "<p>Consulta los alérgenos en la secretaría del $colegio.</p>\n"; ?>
</body>
</html>