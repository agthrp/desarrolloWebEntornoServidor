<h1>DASHBOARD: TU PANEL DE CONTROL</h1>
<h2>Bienvenido/a <?= $user ?></h2>
<a href="index.php?action=auth.logout">Cerrar sesión</a>
<table border="1" cellpadding="5">
    <?php foreach ($tareas as $tarea): ?>
        <tr>
            <td><?= $tarea["id"] ?></td>
            <td><?= $tarea["nombre"]  ?></td>
            <td><?= $tarea["estado"]  ?></td>
        </tr>
    <?php endforeach; ?>
</table>