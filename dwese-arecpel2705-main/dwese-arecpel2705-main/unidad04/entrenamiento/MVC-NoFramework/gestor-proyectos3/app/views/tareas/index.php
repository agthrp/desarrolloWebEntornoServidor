<p><a href="index.php?action=tareas.create">Crear tarea</a></p>
<table border="1" cellpadding="5">
    <?php foreach ($tareas as $tarea): ?>
        <tr>
            <td><?= $tarea["id"] ?></td>
            <td><?= $tarea["nombre"]  ?></td>
            <td><?= $tarea["estado"]  ?></td>
            <td><a href="index.php?action=tareas.show&id=<?= $tarea["id"] ?>">Ver</td>
            <td><a href="index.php?action=tareas.edit&id=<?= $tarea["id"] ?>">Modificar</td>
            <td><a href="index.php?action=tareas.destroy&id=<?= $tarea["id"] ?>">Eliminar</td>
        </tr>
    <?php endforeach; ?>
</table>