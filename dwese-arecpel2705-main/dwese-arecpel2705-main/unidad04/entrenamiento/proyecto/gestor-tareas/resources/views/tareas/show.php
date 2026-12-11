<?php
/**
 * Vista de la ficha de una tarea.
 *
 * @var Tarea $tarea Tarea que se muestra.
 */

declare(strict_types=1);

$fechaLimiteTextoFicha = "Sin fecha";
if ($tarea->getFechaLimite() !== null) {
    $fechaLimiteTextoFicha = $tarea->getFechaLimite()->format("d/m/Y");
}
$vencidaTextoFicha = $tarea->estaVencida() ? " (vencida)" : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tarea <?= $tarea->getId() ?> · Gestor de tareas</title>
</head>
<body>
    <h1>Tarea <?= $tarea->getId() ?></h1>
    <dl>
        <dt>Nombre</dt>
        <dd><?= e($tarea->getNombre()) ?></dd>
        <dt>Asignada a</dt>
        <dd><?= e($tarea->getUsuario()->nombre) ?> (<?= e($tarea->getUsuario()->login) ?>)</dd>
        <dt>Estado</dt>
        <dd><?= e($tarea->getEstado()->nombre) ?></dd>
        <dt>Prioridad</dt>
        <dd><?= e($tarea->getPrioridad()->etiqueta()) ?></dd>
        <dt>Fecha límite</dt>
        <dd><?= e($fechaLimiteTextoFicha) ?><?= e($vencidaTextoFicha) ?></dd>
    </dl>
    <p><a href="index.php">Volver a la lista de tareas</a></p>
</body>
</html>
