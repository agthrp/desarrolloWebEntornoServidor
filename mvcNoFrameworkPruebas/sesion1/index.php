<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>

<body>
    <h1>INICIO DE SESIÓN</h1>
    <form action="home.php" method="post">
        <label>Usuario:</label>
        <input name="user" type="text" maxlength="20">
        <label>Contraseña:</label>
        <input name="password" type="text" maxlength="20">
        <label>Edad:</label>
        <input type="submit" value="Acceder">
    </form>
</body>

</html>