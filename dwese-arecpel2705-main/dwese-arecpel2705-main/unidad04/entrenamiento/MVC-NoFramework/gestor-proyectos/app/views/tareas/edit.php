<form method="POST" action="index.php?action=tareas.update&id=<?=$id?>">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?=$nombre?>" required><br><br>

    <label>Estado:</label><br>
    <input type="text" name="estado" value="<?=$estado?>" required><br><br>

    <button type="submit">Modificar</button>
    <a href="index.php?action=tareas.index">Volver</a>
</form>
