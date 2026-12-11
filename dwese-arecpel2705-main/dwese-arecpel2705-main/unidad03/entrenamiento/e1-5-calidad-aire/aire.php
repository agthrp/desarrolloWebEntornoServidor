<!--
Una estación del paseo marítimo de Torre del Mar mide el índice de calidad del aire. La web municipal muestra el nivel, cada uno con su clase de CSS para darle color, y recomienda si hacer deporte al aire libre:
Índice 	Nivel 	Clase de CSS
Negativo 	dato no válido 	aire-error
De 0 a 50 	buena 	aire-bueno
De 51 a 100 	aceptable 	aire-aceptable
De 101 a 150 	mala 	aire-malo
Más de 150 	muy mala 	aire-muy-malo

Solo se recomienda el deporte al aire libre si el índice está entre 0 y 100.

Escribe aire.php para un índice de 72. Obtén el nivel con un match (true), la clase con otro match a partir del nivel, y la recomendación con el operador ternario dentro del HTML.

Ejemplo (código fuente que debe recibir el navegador)

<h1>Paseo marítimo de Torre del Mar</h1>
<p class="aire-aceptable">Calidad del aire: aceptable (índice 72)</p>
<p>¿Deporte al aire libre? Sí</p>

Con un índice de 160:

<h1>Paseo marítimo de Torre del Mar</h1>
<p class="aire-muy-malo">Calidad del aire: muy mala (índice 160)</p>
<p>¿Deporte al aire libre? Mejor en un espacio cerrado</p>
-->

<?php
$zona = "Paseo marítimo de Torre del Mar";
$indice = 72;

$nivel = match (true) {
    $indice < 0 => "dato no válido",
    $indice <= 50 => "buena",
    $indice <= 100 => "aceptable",
    $indice <= 150 => "mala",
    default => "muy mala"
};

$clase = match ($nivel) {
    "dato no válido" => "aire-error",
    "buena" => "aire-bueno",
    "aceptable" => "aire-aceptable",
    "mala" => "aire-malo",
    "muy mala" => "aire-muy-malo"
};

?>

<h1><?= $zona ?></h1>
<p class="<?= $clase ?>">Calidad del aire: <?= $nivel ?> (índice <?= $indice ?>)</p>
<p>¿Deporte al aire libre? <?= ($indice >= 0 && $indice <= 100) ? "Sí" : "Mejor en un espacio cerrado" ?></p>
