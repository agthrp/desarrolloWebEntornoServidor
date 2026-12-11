<?php
declare(strict_types=1);
require_once __DIR__ . "/funciones.php";   // traigo las funciones

$enviado = $_SERVER["REQUEST_METHOD"] === "POST";   // ¿han pulsado el botón?
$errores = [];                                      // libreta de errores

// Leo lo que escribió el usuario
$nombre = leerTexto($_POST, "nombre");
$apellido = leerTexto($_POST, "apellido");
$edad = leerTexto($_POST, "edad");

if ($enviado) {
    // Texto: no puede estar vacío
    if ($nombre === "") {
        $errores["nombre"] = "Escribe tu nombre";
    }
    if ($apellido === "") {
        $errores["apellido"] = "Escribe tu apellido";
    }
    // Número: entero del 1 al 120
    $numeroEdad = filter_var($edad, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 120]]);
    if ($numeroEdad === false) {
        $errores["edad"] = "La edad es un número del 1 al 120.";
    }
}

// ¿Todo bien? Han enviado y hay 0 errores
$correcto = $enviado && count($errores) === 0;
?>
<?php if ($correcto): ?>
<p>Hola, <?= e($nombre) ?> <?= e($apellido) ?>, tienes <?= $numeroEdad ?> años.</p>
<?php else: ?>
<form action="saludo.php" method="post">
    <p>
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>">
<?php if (isset($errores["nombre"])): ?>
        <span class="error"><?= $errores["nombre"] ?></span>
<?php endif; ?>
    </p>
    <p>
        <label for="apellido">Apellido:</label>
        <input type="text" id="apellido" name="apellido" value="<?= e($apellido) ?>">
<?php if (isset($errores["apellido"])): ?>
        <span class="error"><?= $errores["apellido"] ?></span>
<?php endif; ?>
    </p>
    <p>
        <label for="edad">Edad:</label>
        <input type="number" id="edad" name="edad" value="<?= e($edad) ?>" min="1" max="120">
<?php if (isset($errores["edad"])): ?>
        <span class="error"><?= $errores["edad"] ?></span>
<?php endif; ?>
    </p>
    <p><button type="submit">Enviar</button></p>
</form>
<?php endif; ?>