<form method="POST" action="index.php?action=tareas.store">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Estado:</label><br>
    <input type="text" name="estado" required><br><br>

    <label>Usuario:</label><br>
    <select name="usuario_id">
        <option value=""></option>
        <?php foreach ($usuarios as $usuario): ?>
            <option value="<?= $usuario["id"]?>"><?= $usuario["user"] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Crear</button>
    <a href="index.php?action=tareas.index">Volver</a>
</form>