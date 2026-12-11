<table border="1" cellpadding="5">
    <?php foreach ($tareas as $tarea): ?>
        <tr>
            <td><?= $tarea["id"] ?></td>
            <td><?= $tarea["nombre"]  ?></td>
        </tr>
    <?php endforeach; ?>
</table>