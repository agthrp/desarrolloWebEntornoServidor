<!-- En la carrera popular de Torre del Mar, cada corredor corre una distancia según su categoría, que depende de su edad:
Edad 	Categoría 	Distancia
Menos de 8 	No puede participar 	—
8 y 9 	benjamín 	1000 m
10 y 11 	alevín 	1500 m
12 y 13 	infantil 	2000 m
14 y 15 	cadete 	3000 m
16 y 17 	juvenil 	5000 m
De 18 a 39 	sénior 	10000 m
40 o más 	veterano 	10000 m

Escribe categoria.php, que muestre la categoría y la distancia de Marta, de 15 años. Cada condición debe tener una sola comparación: aprovecha que, en una cadena de elseif, a cada condición solo se llega si las anteriores han sido falsas.

Ejemplo (código fuente que debe recibir el navegador)

<h1>Carrera popular de Torre del Mar</h1>
<p>Marta (15 años): categoría cadete, 3000 metros.</p>

Con 7 años:

<h1>Carrera popular de Torre del Mar</h1>
<p>Marta no puede participar: la edad mínima es de 8 años.</p>
-->

<?php
// constantes
const EDAD_MINIMA = 8;

// datos
$nombre = 'Marta';
$edad = 15;

echo "<h1>Carrera popular de Torre del Mar</h1>\n";

if ($edad < EDAD_MINIMA) {
    echo "<p>{$nombre} no puede participar: la edad minima es de " . EDAD_MINIMA . " años.</p>";
} else {
    if ($edad <= 9) {
        $categoria = 'benjamín';
        $distancia = 1000;
    } elseif ($edad <= 11) {
        $categoria = 'alevín';
        $distancia = 1500;
    } elseif ($edad <= 13) {
        $categoria = 'infantil';
        $distancia = 2000;
    } elseif ($edad <= 15) {
        $categoria = 'cadete';
        $distancia = 3000;
    } elseif ($edad <= 17) {
        $categoria = 'juvenil';
        $distancia = 5000;
    } elseif ($edad <= 39) {
        $categoria = 'sénior';
        $distancia = 10000;
    } else {
        $categoria = 'veterano';
        $distancia = 10000; 
}

    echo "<p>{$nombre} ({$edad} años): categoría {$categoria}, {$distancia} metros.</p>";
}