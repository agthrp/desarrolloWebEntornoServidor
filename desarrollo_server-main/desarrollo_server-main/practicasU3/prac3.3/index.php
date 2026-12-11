<!--PRÁCTICA 3.3
Crea una pequeña aplicación PHP que permita a un alumno inscribirse en un curso
introduciendo su nombre, sus apellidos, su correo electrónico y su edad. Si la inscripción es
correcta, mostrará los datos introducidos junto con un mensaje de bienvenida al curso.
Indicaciones:
● Sigue las indicaciones comunes.
● Novedad: valida que el correo tenga un formato correcto usando filter_var()
con FILTER_VALIDATE_EMAIL.
● Novedad: comprueba que la edad sea un número entero y que el alumno sea mayor
de edad (18 años o más).
● Si hay varios errores, muéstralos todos a la vez en una lista, no solo el primero.
Pista: guarda los mensajes en un array $errores
-->

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pracu3-3</title>
</head>

<body>

    <h1>FORMULARIO DE RECOGIDA DE DATOS</h1>

    <form action="home.php" method="post">
        <label>nombre:</label>
        <input name="nombre" type="text" maxlength="29" required></input>
        <br>

        <label>apellidos:</label>
        <input name="apellidos" type="text" maxlength="29" required></input>
        <br>

        <label>correo electrónico:</label>
        <input name="correo" type="email" maxlength="29" required></input>
        <br>

        <label>edad:</label>
        <input name="edad" type="number" min="18" max="120" maxlength="3" required></input>
        <br>

        <input type="submit" value="confirmar">
        <br>
    </form>

</body>

</html>