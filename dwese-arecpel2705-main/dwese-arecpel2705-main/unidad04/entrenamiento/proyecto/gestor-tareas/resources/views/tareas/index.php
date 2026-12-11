<?php
/**
 * Vista de la lista de tareas.
 *
 * @var Tarea[] $tareas     Tareas que se muestran, ya ordenadas.
 * @var int     $pendientes Número de tareas sin finalizar.
 */

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tareas · Gestor de tareas</title>
</head>
<body>
    <h1>Tareas</h1>
    <p>Hay <?= $pendientes ?> tareas sin finalizar de un total de <?= count($tareas) ?>.</p>
    <table>
        <tr>
            <th>Tarea</th>
            <th>Asignada a</th>
            <th>Estado</th>
            <th>Prioridad</th>
            <th>Fecha límite</th>
        </tr>
<?php foreach ($tareas as $tarea): ?>
        <?php
        $fechaLimiteTexto = "Sin fecha";
        if ($tarea->getFechaLimite() !== null) {
            $fechaLimiteTexto = $tarea->getFechaLimite()->format("d/m/Y");
        }
        $vencidaTexto = $tarea->estaVencida() ? " (vencida)" : "";
        ?>
        <tr>
            <td><a href="tarea.php?id=<?= $tarea->getId() ?>"><?= e($tarea->getNombre()) ?></a></td>
            <td><?= e($tarea->getUsuario()->nombre) ?></td>
            <td><?= e($tarea->getEstado()->nombre) ?></td>
            <td><?= e($tarea->getPrioridad()->etiqueta()) ?></td>
            <td><?= e($fechaLimiteTexto) ?><?= e($vencidaTexto) ?></td>
        </tr>
<?php endforeach; ?>
    </table>
</body>
</html>
