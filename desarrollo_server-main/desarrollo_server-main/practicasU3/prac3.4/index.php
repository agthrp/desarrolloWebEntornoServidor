<!-- PRÁCTICA 3.4
Crea una pequeña aplicación PHP que simule el formulario de contacto de una web. El
usuario introducirá su nombre, su correo electrónico, el motivo de la consulta y un mensaje.
Si el envío es correcto, mostrará un resumen de la consulta y el mensaje «Hemos recibido
tu consulta. Te responderemos en un plazo de 48 horas».
Indicaciones:
• Sigue las indicaciones comunes.
• Novedad: el motivo se elige con una lista desplegable (select) con tres opciones:
Información, Soporte técnico y Reclamación.
• Novedad: el mensaje se escribe en un textarea y debe tener al menos 20 caracteres. Usa
strlen() o mb_strlen() para comprobarlo.
• Si el motivo es «Reclamación», añade al resumen el texto «Tu reclamación tiene prioridad
alta».
-->

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pracu3-4</title>
</head>

<body>

    <h1>FORMULARIO DE CONTACTO</h1>

    <form action="home.php" method="post">
        <label>nombre:</label>
        <input name="nombre" type="text" maxlength="29"></input>
        <br>

        <label>correo electrónico:</label>
        <input name="correo" type="email" maxlength="29"></input>
        <br>

        <label>motivo de la consulta:</label>
        <select name="motivo">
            <option value="Información">Información</option>
            <option value="Soporte técnico">Soporte técnico</option>
            <option value="Reclamación">Reclamación</option>
        </select>
        <br>

        <label>mensaje:</label>
        <textarea name="mensaje" rows="6" cols="40"></textarea>
        <br>

        <input type="submit" value="enviar">
        <br>
    </form>

</body>

</html>
