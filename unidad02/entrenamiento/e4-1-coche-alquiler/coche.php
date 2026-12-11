<?php
$modelo = "Seat Ibiza";        // string
$plazas = 5;                   // int
$consumo = 5.4;                // float
$esAutomatico = true;          // bool
$tieneGps = false;             // bool
$matriculaProvisional = null;  // null
?>
<h1>Coche de alquiler: <?= $modelo ?></h1>
<ul>
    <li>Plazas: <?= $plazas ?></li>
    <li>Consumo: <?= $consumo ?> l/100 km</li>
    <li>Automático: <?= $esAutomatico ?></li>
    <li>GPS: <?= $tieneGps ?></li>
    <li>Matrícula provisional: <?= $matriculaProvisional ?></li>
</ul>
<p>Automático (como número): <?= (int) $esAutomatico ?></p>
<p>GPS (como número): <?= (int) $tieneGps ?></p>