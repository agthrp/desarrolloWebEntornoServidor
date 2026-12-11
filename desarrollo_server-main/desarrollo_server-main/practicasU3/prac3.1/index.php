<!-- PRÁCTICA 3.1
Crea una pequeña aplicación PHP que permita a un usuario registrarse introduciendo su
nombre, correo electrónico y edad. Si el registro se ha producido satisfactoriamente
mostrará esos mismos datos en pantalla junto con un mensaje de bienvenida.
Para llevar a cabo la implementación debes seguir las siguientes indicaciones:
● Separa físicamente el formulario de recogida de datos del procesamiento de los
datos. Esto es, utiliza al menos dos ficheros.
● Para el paso de parámetros utiliza el método POST.
● Asegúrate de que ningún campo esté vacío.
● Limpia los datos usando trim() y htmlspecialchars().
● Si falta algún dato, muestra un mensaje de error.
-->

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pracu3-1</title>
</head>

<body>

    <h1>FORMULARIO DE RECOGIDA DE DATOS</h1>

    <form action="home.php" method="post">
        <label>nombre:</label>
        <input name="nombre" type="text" maxlength="29" required></input>
        <br>

        <label>correo electrónico:</label>
        <input name="correo" type="email" maxlength="29" required></input>
        <br>

        <label>edad:</label>
        <input name="edad" type="number" maxlength="2" required></input>
        <input type="submit" value="confirmar">
        <br>
    </form>

</body>

</html>