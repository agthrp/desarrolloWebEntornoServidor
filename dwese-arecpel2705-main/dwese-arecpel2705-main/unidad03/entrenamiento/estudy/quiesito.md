Aquí tienes las chuletillas **con los comentarios dentro del código**, explicando para qué sirve cada cosa.

## 1. Funciones

```php
<?php
declare(strict_types=1);   // PHP estricto con los tipos. Va al principio de cada fichero.

// e() = escapar. Protege lo que escribió el usuario antes de pintarlo en la página.
function e(string $texto): string {
    return htmlspecialchars($texto);   // convierte < > " en texto inofensivo
}

// Lee UN campo de texto de $_POST o $_GET sin que falle si no existe.
function leerTexto(array $datos, string $campo): string {
    $valor = $datos[$campo] ?? "";                    // "??" = si no existe, usa "" (vacío)
    return is_string($valor) ? trim($valor) : "";     // si es texto, quita espacios de los extremos
}

// Lee un campo que llega como LISTA (semanas[], cantidad[P01]).
function leerLista(array $datos, string $campo): array {
    $valor = $datos[$campo] ?? [];                    // si no existe, lista vacía
    return is_array($valor) ? $valor : [];            // si alguien mandó un texto, también lista vacía
}

// Comprueba que la fecha EXISTE (el 30/02 no existe).
function esFechaValida(string $fecha): bool {
    $partes = explode("-", $fecha);                   // "2026-12-30" -> ["2026","12","30"]
    if (count($partes) !== 3) { return false; }       // tiene que tener 3 trozos
    [$anio, $mes, $dia] = $partes;                    // reparte los trozos en 3 variables
    if (!ctype_digit($anio) || !ctype_digit($mes) || !ctype_digit($dia)) { return false; }  // solo cifras
    return checkdate((int) $mes, (int) $dia, (int) $anio);   // OJO al orden: MES, DÍA, AÑO
}

// Pasa "2026-12-30" a "30/12/2026". Opcionalmente suma días (para la devolución).
function formatearFecha(string $fecha, int $diasMas = 0): string {
    return date("d/m/Y", strtotime("$fecha +$diasMas days"));   // strtotime entiende "+3 days"
}

// Pasa 7.5 a "7,50 €": 2 decimales, coma decimal, punto de miles.
function formatearEuros(float $importe): string {
    return number_format($importe, 2, ",", ".") . " €";
}

// Años cumplidos en una fecha concreta.
function calcularEdad(string $nacimiento, string $fecha): int {
    [$a1, $m1, $d1] = explode("-", $nacimiento);      // año, mes, día de nacimiento
    [$a2, $m2, $d2] = explode("-", $fecha);           // año, mes, día de la fecha de referencia
    $edad = (int) $a2 - (int) $a1;                    // resta de años
    if ($m2 . $d2 < $m1 . $d1) { $edad--; }          // si aún no cumplió ese año, un año menos
    return $edad;
}
```

## 2. Recetas de validación

```php
// TEXTO obligatorio: vacío = "" (dos comillas juntas)
if ($x === "") { $errores["x"] = "mensaje"; }

// NÚMERO con rango: filter_var devuelve el número si vale, o false si no
$n = filter_var($x, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 999]]);
if ($n === false) { $errores["x"] = "mensaje"; }

// DESPLEGABLE / RADIO: ¿el valor está entre los permitidos?
if (!array_key_exists($x, LISTA)) { ... }    // cuando la lista tiene claves ("casco" => "Casco")
if (!in_array($x, LISTA, true)) { ... }      // cuando es una lista simple ["1","3","7"]; true = comparación estricta

// FECHA con dos reglas del MISMO campo: if / elseif (la segunda solo se mira si la primera pasa)
if (!esFechaValida($f)) { ... } elseif ($f < $hoy) { ... }   // fechas AAAA-MM-DD se comparan como texto

// CASILLA: solo llega en $_POST si está marcada, por eso se usa isset (da true/false)
$acepta = isset($_POST["acepta"]);
if (!$acepta) { ... }                        // obligatoria. Si es opcional, no se valida

// CORREO
if (filter_var($c, FILTER_VALIDATE_EMAIL) === false) { ... }

// CÓDIGO POSTAL: solo cifras Y 5 caracteres
if (!ctype_digit($cp) || strlen($cp) !== 5) { ... }

// CASILLAS MÚLTIPLES semanas[]
$semanas = leerLista($_POST, "semanas");
if (count($semanas) === 0) { ... }           // no marcó ninguna
foreach ($semanas as $s) {
    // si alguien manipuló el HTML con F12 y mandó la semana 7: error, vaciar y salir
    if (!is_string($s) || !array_key_exists($s, SEMANAS)) { /* error */ $semanas = []; break; }
}

// CAMPOS cantidad[P01]: $codigo = la clave ("P01"), $valor = lo que escribió
foreach ($recibidas as $codigo => $valor) {
    // ... si hay error: apuntarlo y "continue" (pasar a la siguiente sin seguir con esta)
}
```

## 3. Repintar y mostrar errores en el formulario

```php
<!-- TEXTO, NÚMERO, FECHA: vuelve a poner lo que escribió. e() porque lo escribió el usuario -->
<input value="<?= e($x) ?>">

<!-- DESPLEGABLE: marca "selected" la opción que coincide con lo elegido.
     (string) porque las claves numéricas son enteros y lo que llega del formulario es texto -->
<option value="<?= $v ?>"<?= (string) $v === $x ? " selected" : "" ?>>

<!-- RADIO: igual pero con "checked" -->
<input type="radio" ...<?= $op === $x ? " checked" : "" ?>>

<!-- CASILLA: "checked" si estaba marcada -->
<input type="checkbox" ...<?= $acepta ? " checked" : "" ?>>

<!-- CASILLAS MÚLTIPLES: "checked" si su valor está dentro de la lista elegida -->
<input type="checkbox" name="semanas[]" ...<?= in_array((string) $n, $semanas, true) ? " checked" : "" ?>>

<!-- ERROR junto al campo: solo sale si hay error para ese campo.
     Sin e() porque el mensaje lo escribimos nosotros, no el usuario -->
<?php if (isset($errores["x"])): ?>
    <span class="error"><?= $errores["x"] ?></span>
<?php endif; ?>
```

## 4. Esqueleto del fichero principal

```php
<?php
declare(strict_types=1);
require_once __DIR__ . "/funciones.php";   // trae las funciones (y falla si el fichero no existe)

$enviado = $_SERVER["REQUEST_METHOD"] === "POST";   // ¿han pulsado el botón? (false la primera vez)
$errores = [];                                       // libreta de errores, vacía al empezar

$campo = leerTexto($_POST, "campo");   // LEER todos los campos

if ($enviado) {                        // VALIDAR solo si han enviado (si no, saldrían errores sin escribir nada)
    // un bloque por campo
}

$correcto = $enviado && count($errores) === 0;   // enviado Y 0 errores

if ($correcto) {
    // CALCULAR aquí: no tiene sentido calcular con datos erróneos
}
?>
<?php if ($correcto): ?>
    <!-- resumen -->
<?php else: ?>
    <!-- formulario con valores repintados y errores -->
<?php endif; ?>
```

## 5. Reglas de oro

```php
// $errores["campo"] = "..."  -> un error por campo (se muestra junto al campo)
// $errores[] = "..."         -> lista de errores (se muestran todos juntos)

// "campo" del error: debe ser IDÉNTICO al escribirlo y al leerlo
// ("apellidos" vs "apellido" no coincide y el error no sale)

// Lo que llega de $_POST SIEMPRE es texto: "3" y no 3. Por eso se compara con (string)

// Filas opcionales de una tabla (comedor, descuento, envío) -> dentro de un if
```

¡Mucha suerte! Lo vas a hacer mejor de lo que crees. 💪