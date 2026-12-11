<!--
La línea 2 de autobús sale de Vélez-Málaga hacia Torre del Mar cada 25 minutos, desde las 7:00 hasta las 10:00 como muy tarde. Escribe horario.php, que genere la lista de salidas de la mañana, con las horas y los minutos siempre con dos cifras, y cuente cuántas salidas hay.

Ejemplo (código fuente que debe recibir el navegador)

<h1>Línea 2: Vélez-Málaga – Torre del Mar</h1>
<ul>
    <li>07:00</li>
    <li>07:25</li>
    <li>07:50</li>
    <li>08:15</li>
    <li>08:40</li>
    <li>09:05</li>
    <li>09:30</li>
    <li>09:55</li>
</ul>
<p>Salidas por la mañana: 8</p>
-->

<?php
$inicio = 7 * 60;
$fin = 10 * 60;
$intervalo = 25;
$salidas = 0;
?>
<h1>Línea 2: Vélez-Málaga - Torre del Mar</h1>
<ul>
<?php for ($minutos = $inicio; $minutos <= $fin; $minutos += $intervalo): ?>
<?php
    $salidas++;
    $horas = (int) ($minutos / 60);
    $mins = $minutos % 60;
    $horaFormateada = ($horas < 10 ? "0$horas" : "$horas") . ":" . ($mins < 10 ? "0$mins" : "$mins");
?>
    <li><?= $horaFormateada ?></li>
<?php endfor; ?>
</ul>
<p>Salidas por la mañana: <?= $salidas ?></p>