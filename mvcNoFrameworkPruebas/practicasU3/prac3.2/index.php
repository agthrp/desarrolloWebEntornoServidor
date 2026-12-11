<!-- PRÁCTICA 3.2
Crea una pequeña aplicación PHP que permita a un cliente reservar mesa introduciendo su
nombre, su teléfono, la fecha de la reserva y el número de comensales. Si la reserva se
realiza correctamente, mostrará un resumen con todos los datos y un mensaje de
confirmación del tipo «Gracias, Ana. Tu mesa para 4 personas está reservada para el
12/10/2026».
Indicaciones:
● Sigue las indicaciones comunes.
● Usa un campo de tipo date para la fecha y uno de tipo number para los
comensales.
● Novedad: comprueba que el número de comensales esté entre 1 y 10. Si no lo está,
muestra un mensaje de error específico.
● Muestra la fecha en formato día/mes/año en el mensaje de confirmación
-->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pracu3-2</title>
</head>

<body>

    <h1>FORMULARIO DE RECOGIDA DE DATOS</h1>

    <form action="home.php" method="post">
        <label>nombre:</label>
        <input name="nombre" type="text" maxlength="29" required></input>
        <br>

        <label>teléfono:</label>
        <input name="telefono" type="tel" maxlength="9" required></input>
        <br>

        <label>fecha reservada:</label>
        <input name="fecha" type="date" maxlength="29" required></input>
        <br>

        <label>número de comensales:</label>
        <input name="numcomensales" type="number" min="1" max="10" maxlength="2" required></input>
        
        <input type="submit" value="confirmar">
        <br>
    </form>

</body>

</html>