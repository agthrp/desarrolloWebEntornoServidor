<?php
// Bloque inicial con los datos
$instalacion = "Polideportivo Municipal de Torre del Mar";
$aperturaSemana = "8:00";
$cierreSemana = "22:00";
$horarioSabado = "de 9:00 a 14:00";
$telefono = "952 000 000";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horario · <?= $instalacion ?></title>
</head>
<body>
    <h1><?= $instalacion ?></h1>
    <ul>
        <li>De lunes a viernes: de <?= $aperturaSemana ?> a <?= $cierreSemana ?></li>
        <li>Sábados: <?= $horarioSabado ?></li>
        <li>Domingos y festivos: cerrado</li>
    </ul>
    <p>Reservas de pistas: <?= $telefono ?></p>
</body>
</html>