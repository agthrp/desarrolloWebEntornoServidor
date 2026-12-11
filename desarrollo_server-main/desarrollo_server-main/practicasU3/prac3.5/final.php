<?php
    $nombre = htmlspecialchars(trim($_GET["nombre"] ?? ""));
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Final</title>
</head>

<body>
    <h2>Gracias por su visita<?php if ($nombre != "") { echo ", $nombre"; } ?></h2>
    <a href="index.php">Volver al inicio</a>
</body>

</html>
