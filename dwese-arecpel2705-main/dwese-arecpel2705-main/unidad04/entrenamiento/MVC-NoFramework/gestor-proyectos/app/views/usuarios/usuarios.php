<p><a href="index.php?action=altausuarios">Crear usuario</a></p>
<table border="1" cellpadding="5">
    <?php foreach ($usuarios as $usuario): ?>
        <tr>
            <td><?= $usuario["id"] ?></td>
            <td><?= $usuario["nombre"]  ?></td>
            <td><?= $usuario["estado"]  ?></td>
        </tr>
    <?php endforeach; ?>
</table>