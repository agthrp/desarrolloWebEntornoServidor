<?php
/**
 * Listado de los animales del refugio, con filtro por especie (?especie=).
 */

declare(strict_types=1);

require_once __DIR__ . "/datos.php";
require_once __DIR__ . "/funciones.php";

// TAREA 3: lee la especie que llega en la URL (parámetro «especie»).
// Si no llega, se muestran todos los animales.
$especie = isset($_GET["especie"]) ? trim((string) $_GET["especie"]) : "";

// TAREA 3: obtén la lista de especies distintas, sin repetir, a partir de $animales.
$especies = array_unique(array_column($animales, "especie"));


// TAREA 4: selecciona los animales que hay que mostrar con filtrarPorEspecie().
$animalesFiltrados = filtrarPorEspecie($animales, $especie);
//foreach ($animalesFiltrados as $id => $animal):

?>
<h1>Refugio Huellas del Sur · Animales en adopción</h1>
<nav>
    <a href="animales.php">Todos</a>
    <?php foreach ($especies as $esp): ?>
        <a href="animales.php?especie=<?= e(urldecode($esp)) ?>"><?= e($esp) ?></a>
        <!-- TAREA 3: un enlace por especie: animales.php?especie=… -->
    <?php endforeach; ?>
</nav>
<table>
    <tr>
        <th>Nombre</th>
        <th>Especie</th>
        <th>Edad</th>
        <th>Sexo</th>
        <th>Tamaño</th>
        <th>Adopción</th>
        <!-- TAREA 1: una fila por animal. Muestra primero la edad en meses; -->
        <?php foreach ($animales as $id => $animal): ?>
        <tr>
            <td><?= e($animal["nombre"]) ?></td>
            <td><?= e($animal["especie"]) ?></td>
            <td><?= e(textoEdad($animal["edad"])) ?></td> <!-- en la TAREA 2 cámbiala por textoEdad(). -->
            <td><?= e($animal["sexo"]) ?></td>
            <td><?= e($animal["tamanio"]) ?></td>
            <td></td>
        <tr>
        <?php endforeach; ?>
    </tr>

    <!-- TAREA 5: en la columna «Adopción», si el animal está disponible,
        un enlace «Solicitar» a solicitud.php?id=…; si no, el texto «Adoptado». -->
    <td>
        <?php if ($animal["disponible"] === true): ?>
            <a href="solicitud.php?id=<?= e(urldecode((string) $id)) ?>">Solicitar</a>
        <?php else: ?>
            «Adoptado»
        <?php endif; ?>
    </td>
</table>