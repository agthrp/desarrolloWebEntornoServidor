<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>

<body>
    <?php

    ?>
    <h1>FORMULARIO DE RECOGIDA DE DATOS</h1>
    <form action="home.php" method="post">
        <label>Nombre:</label>
        <input name="nombre" type="text" maxlength="20">
        <label>Apellidos:</label>
        <input name="apellidos" type="text" maxlength="20">
        <label>Edad:</label>
        <input name="edad" type="number" maxlength="20">
        <input type="submit" value="Confirmar">
    </form>
</body>

</html>