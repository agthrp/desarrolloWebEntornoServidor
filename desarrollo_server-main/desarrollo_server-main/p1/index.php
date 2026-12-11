<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola Mundo PHP</title>
</head>

<body>

    <h1>FORMULARIO DE RECOGIDA DE DATOS</h1>

    <form action="home.php" method="post">
        <label>nombre:</label>
        <input name="nombre" type="text" maxlength="29"></input>
        <br>

        <label>apellidos:</label>
        <input name="apellidos" type="text" maxlength="29"></input>
        <br>

        <label>edad:</label>
        <input name="edad" type="number" maxlength="2"></input>
        <input type="submit" value="confirmar">
        <br>
    </form>

</body>

</html>