require_once → "traigo las funciones"
const MATERIALES → "opciones permitidas"
$enviado → "¿han pulsado el botón?"
$errores = [] → "libreta de errores"
leerTexto(...) → "leo lo que escribió el usuario"
if ($enviado) { → "compruebo cada campo"
$errores["x"] = ... → "apunto un error"
$correcto → "¿todo bien?"
value="<?= e($socio) ?>" → "pinto lo que escribió"
isset($errores["x"]) → "si hay error, lo enseño"

--------------------------------------------------------------------------------------------------------------------------

ESQUELETO: require_once → const → $enviado/$errores → leerTexto → if($enviado){validar} → $correcto → HTML

VALIDAR:
  número   → filter_var(..., FILTER_VALIDATE_INT, min_range/max_range) === false
  lista    → !array_key_exists($x, LISTA)   o   !in_array($x, LISTA, true)
  fecha    → !esFechaValida($f)  y  elseif ($f < $hoy)
  casilla  → !$acepta
  texto    → $x === ""

REPINTAR:
  texto    → value="<?= e($x) ?>"
  select   → <?= $valor === $x ? " selected" : "" ?>
  radio    → <?= $opcion === $x ? " checked" : "" ?>
  casilla  → <?= $acepta ? " checked" : "" ?>

ERROR:  <?php if (isset($errores["x"])): ?> <span class="error"><?= $errores["x"] ?></span> <?php endif; ?>

checkdate → (MES, DÍA, AÑO)

--------------------------------------------------------------------------------------------------------------------------

<?php
declare(strict_types=1);
require_once __DIR__ . "/funciones.php";

// 1. Listas de opciones válidas
const MATERIALES = ["casco" => "Casco", "arnes" => "Arnés"];
const DIAS_PERMITIDOS = ["1", "3", "7"];

// 2. Variables iniciales
$hoy = date("Y-m-d");
$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
$errores = [];

// 3. Leer los campos
$socio = leerTexto($_POST, "socio");
$acepta = isset($_POST["acepta"]);

// 4. Validar
if ($enviado) {
    // un bloque por campo
}

// 5. ¿Todo bien?
$correcto = $enviado && count($errores) === 0;
?>
<!-- 6. HTML: if ($correcto) resumen, else formulario -->


-----------------------------------------------------------------------------------------------------------------------------


