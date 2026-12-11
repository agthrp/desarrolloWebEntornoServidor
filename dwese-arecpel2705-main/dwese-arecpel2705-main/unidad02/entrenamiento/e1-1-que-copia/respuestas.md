# Ejercicio 1.1. ¿Qué copia y qué ejecuta?

## 1. Qué copia y qué ejecuta el intérprete

- Copia tal cual:
    * <p>Autora: ...</p>
    * <p>Horario de préstamo: de 10:00 a 14:00.</p>
- Ejecuta:
    * <?php
    // Datos de ejemplo: más adelante vendrán de una base de datos.
    $titulo = "La sombra del faro";
    $autora = "Marta Ruiz";
    $ejemplares = 3;
    ?>
    * <p>... <?= $autora ?></p>
    * <?php echo "<p>Ejemplares disponibles: $ejemplares</p>\n"; ?>

## 2. HTML que espero recibir

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Municipal</title>
</head>
<body>
    <h1>La sombra del faro</h1>
    <p>Autora: Marta Ruiz</p>
    <p>Ejemplares disponibles: 3</p>
    <p>Horario de préstamo: de 10:00 a 14:00.</p>
</body>
</html>

## 3. Comparación con el código fuente real
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Municipal</title>
</head>
<body>
    <h1>La sombra del faro</h1>
    <p>Autora: Marta Ruiz</p>
    <p>Ejemplares disponibles: 3</p>
    <p>Horario de préstamo: de 10:00 a 14:00.</p>
</body>
</html>
…