<!--
La Protectora Huellas de la Axarquía publica una ficha de cada animal en adopción. Algunos datos pueden faltar, y la ficha debe mostrar un valor por defecto:
Dato 	Variable 	Si falta
Nombre con el que se la llama 	$apodo (puede ser un texto vacío) 	Se usa su nombre
Raza 	$raza (puede ser null) 	«mestizo»
Edad 	$edad 	«1 año», pero «2 años», «3 años»…
Vacunación 	$vacunado (true o false) 	«Vacunada» o «Vacunación pendiente»
Chip 	$chip (puede no existir) 	«sin chip»
Observaciones 	$observaciones (puede no existir) 	«Sin observaciones.»

Escribe ficha.php para Canela, de 1 año, sin apodo (""), con la raza a null, sin vacunar y sin variables $chip ni $observaciones. Da su valor por defecto a 
$observaciones con ??=, al principio del programa. Ningún dato debe producir un aviso.

Ejemplo (código fuente que debe recibir el navegador)

<h1>Canela</h1>
<p>La llamamos: Canela</p>
<p>Raza: mestizo</p>
<p>Edad: 1 año</p>
<p>Vacunación pendiente</p>
<p>Chip: sin chip</p>
<p>Sin observaciones.</p>
<p>Protectora Huellas de la Axarquía</p>
-->

<?php
$nombre = "Canela";
$apodo = "";
$raza = null;
$edad = 1;
$vacunado = false;

$observaciones ??= "Sin observaciones.";
?>

<h1><?= $nombre ?></h1>
<p>La llamamos: <?= $apodo ?: $nombre ?></p>
<p>Raza: <?= $raza ?? "mestizo" ?></p>
<p>Edad: <?= $edad ?> año<?= $edad > 1 ? "s" : "" ?></p>
<p><?= $vacunado ? "Vacunada" : "Vacunación pendiente" ?></p>
<p>Chip: <?= $chip ?? "sin chip" ?></p>
<p><?= $observaciones ?></p>
<p>Protectora Huellas de la Axarquía</p>
