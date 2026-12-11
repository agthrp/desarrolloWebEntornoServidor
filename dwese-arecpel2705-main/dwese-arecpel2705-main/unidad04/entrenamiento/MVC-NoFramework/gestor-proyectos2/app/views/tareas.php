<p><a href="index.php?action=altatareas">Crear tarea</a></p>
<table border="1" cellpadding="5">
    <?php foreach ($tareas as $tarea): ?>
        <tr>
            <td><?= $tarea["id"] ?></td>
            <td><?= $tarea["nombre"]  ?></td>
            <td><?= $tarea["estado"]  ?></td>
            <td><a href="index.php?action=edittareas&id=<?= $tarea["id"] ?>">Modificar</a></td>
        </tr>
    <?php endforeach; ?>
</table>
