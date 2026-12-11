<!--
Sara quiere ir al viaje de estudios, que cuesta 320 €. Ya tiene 50 € en la hucha y cada semana ahorra 45 €. Escribe hucha.php, que muestre lo que tiene ahorrado al final de cada semana y cuántas semanas necesita para reunir el dinero del viaje.

Ejemplo (código fuente que debe recibir el navegador)

<h1>La hucha de Sara para el viaje de estudios</h1>
<p>Al empezar: 50 €</p>
<p>Semana 1: 95 €</p>
<p>Semana 2: 140 €</p>
<p>Semana 3: 185 €</p>
<p>Semana 4: 230 €</p>
<p>Semana 5: 275 €</p>
<p>Semana 6: 320 €</p>
<p>En 6 semanas tendrá los 320 € del viaje.</p>

Comprueba qué ocurre si ya tiene 320 € al empezar: no debería mostrar ninguna semana.
-->

<?php
$objetivo = 320;
$ahorrado = 50;
$ahorroSemanal = 45;
$semanas = 0;

echo "<h1>La hucha de Sara para el viaje de estudios</h1>\n";
echo "<p>Al empezar: $ahorrado €</p>\n";

while ($ahorrado < $objetivo) {
    $semanas++;
    $ahorrado += $ahorroSemanal;
    echo "<p>Semana $semanas: $ahorrado €</p>\n";
}

echo "<p>En $semanas semanas tendrá los $objetivo € del viaje.</p>\n";