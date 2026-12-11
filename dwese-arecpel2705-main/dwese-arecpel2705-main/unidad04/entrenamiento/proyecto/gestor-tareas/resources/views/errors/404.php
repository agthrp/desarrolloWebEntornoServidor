<?php
/**
 * Vista que se muestra cuando no existe lo que se ha pedido.
 *
 * @var string $mensaje Explicación de lo que no se ha encontrado.
 */

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>No encontrado · Gestor de tareas</title>
</head>
<body>
    <h1>No encontrado</h1>
    <p><?= e($mensaje) ?></p>
    <p><a href="index.php">Volver a la lista de tareas</a></p>
</body>
</html>
