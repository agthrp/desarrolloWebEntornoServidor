<?php
declare(strict_types=1);

require_once __DIR__ . "/datos.php";
require_once __DIR__ . "/funciones.php";

// ¿Han llegado datos por POST? Si abres pedido.php escribiendo la URL, será false.
$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
$errores = [];      // lista de mensajes de error (aquí no hay un error por campo, sino una lista)
$cantidades = [];   // solo las plantas con unidades > 0, ya convertidas a número

// 1. LEER lo que ha llegado
$recibidas = leerLista($_POST, "cantidad");   // la lista cantidad[...]
$nombre = leerTexto($_POST, "nombre");
$entrega = leerTexto($_POST, "entrega");
$cp = leerTexto($_POST, "cp");

// 2. VALIDAR
if (!$enviado) {
    // Si abren pedido.php directamente, no hay pedido que validar
    $errores[] = "No has enviado ningún pedido.";   // "[]" = añadir al final de la lista
} else {
    // Recorre cada planta recibida. $codigo = la clave ("P01"), $valor = lo que escribió el usuario
    foreach ($recibidas as $codigo => $valor) {
        // ¿El código existe en el catálogo? (alguien pudo cambiar el name con F12 y mandar "P99")
        if (!array_key_exists($codigo, PLANTAS)) {
            $errores[] = "Hay una planta que no existe.";
            continue;   // salta a la siguiente planta sin seguir comprobando esta
        }
        $nombrePlanta = PLANTAS[$codigo]["nombre"];
        // ¿El valor es un texto? (podría llegar una lista si manipulan el formulario)
        if (!is_string($valor)) {
            $errores[] = "Las unidades de $nombrePlanta no son válidas.";
            continue;
        }
        // ¿Es un entero entre 0 y 20? filter_var devuelve el número, o false si no vale
        $unidades = filter_var(trim($valor), FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => MAX_UNIDADES]]);
        if ($unidades === false) {
            $errores[] = "Las unidades de $nombrePlanta tienen que ser un número del 0 al " . MAX_UNIDADES . ".";
            continue;
        }
        // Solo guardamos las plantas con alguna unidad. Es lo que necesita la factura.
        if ($unidades > 0) {
            $cantidades[$codigo] = $unidades;
        }
    }
    // Si ninguna planta tiene unidades, la lista está vacía: no han pedido nada
    if (count($cantidades) === 0) {
        $errores[] = "Tienes que pedir al menos una planta.";
    }
    if ($nombre === "") {
        $errores[] = "Escribe tu nombre.";
    }
    // La entrega solo puede ser una de las dos opciones. "!==" es "distinto de", "&&" es "y".
    if ($entrega !== "tienda" && $entrega !== "domicilio") {
        $errores[] = "Elige la forma de entrega.";
    }
    // El código postal solo se exige si es a domicilio
    if ($entrega === "domicilio") {
        if ($cp === "") {
            $errores[] = "Para la entrega a domicilio, escribe el código postal.";
            // elseif porque son dos reglas del MISMO campo: solo se mira la segunda si la primera pasa
        } elseif (!ctype_digit($cp) || strlen($cp) !== 5) {
            // ctype_digit = solo cifras; strlen = cuántos caracteres tiene
            $errores[] = "El código postal tiene 5 cifras.";
        }
    }
}

// ¿Todo bien? Han enviado y la lista de errores está vacía
$correcto = $enviado && count($errores) === 0;

// 3. CALCULAR (solo si todo está bien, para no calcular con datos malos)
if ($correcto) {
    $lineas = calcularLineas(PLANTAS, $cantidades);
    // array_column saca solo la columna "importe" de cada línea; array_sum las suma
    $subtotal = array_sum(array_column($lineas, "importe"));
    $envio = 0.0;
    // El envío se cobra solo si es a domicilio Y el subtotal no llega a 50 €
    if ($entrega === "domicilio" && $subtotal < ENVIO_GRATIS_DESDE) {
        $envio = COSTE_ENVIO;
    }
    $total = $subtotal + $envio;
}
?>
<?php if ($correcto): ?>
    <h1>Vivero El Trapiche · Tu pedido</h1>
    <!-- e() porque el nombre y el código postal los escribió el usuario -->
    <p>Gracias, <?= e($nombre) ?>. Este es tu pedido
        (<?= $entrega === "domicilio" ? "a domicilio, código postal " . e($cp) : "recogida en el vivero" ?>):</p>
    <table>
        <tr>
            <th>Planta</th>
            <th>Unidades</th>
            <th>Precio</th>
            <th>Importe</th>
        </tr>
        <?php foreach ($lineas as $linea): ?>
            <!-- Una fila por cada línea de la factura -->
            <tr>
                <td><?= $linea["nombre"] ?></td>
                <td><?= $linea["unidades"] ?></td>
                <td><?= formatearEuros($linea["precio"]) ?></td>
                <td><?= formatearEuros($linea["importe"]) ?></td>
            </tr>
        <?php endforeach; ?>
        <!-- colspan="3": la celda ocupa 3 columnas, para que el importe quede en la cuarta -->
        <tr>
            <th colspan="3">Subtotal</th>
            <td><?= formatearEuros($subtotal) ?></td>
        </tr>
        <?php if ($entrega === "domicilio"): ?>
            <!-- La fila del envío solo sale si es a domicilio (si es gratis, pondrá 0,00 €) -->
            <tr>
                <th colspan="3">Envío</th>
                <td><?= formatearEuros($envio) ?></td>
            </tr>
        <?php endif; ?>
        <tr>
            <th colspan="3">Total (IVA incluido)</th>
            <td><?= formatearEuros($total) ?></td>
        </tr>
    </table>
<?php else: ?>
    <h1>Vivero El Trapiche · Hay errores en tu pedido</h1>
    <ul>
        <?php foreach ($errores as $error): ?>
            <!-- Un <li> por cada error. No lleva e() porque los mensajes los escribimos nosotros -->
            <li><?= $error ?></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="catalogo.php">Volver al catálogo</a></p>
<?php endif; ?>