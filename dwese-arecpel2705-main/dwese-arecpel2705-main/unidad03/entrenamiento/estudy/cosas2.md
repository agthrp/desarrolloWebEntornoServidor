## BLOQUE 1: ¿Qué es `e()`?

Es una función que **protege** tu página. Imagina que en el campo "socio" alguien escribe esto:

```
<script>alert("hackeado")</script>
```

Si tú lo pintas tal cual en la página, el navegador lo **ejecuta** como código. Peligroso.

`e()` convierte los símbolos peligrosos (`<`, `>`, `"`) en texto inofensivo, para que se vean como letras y no se ejecuten.

```php
function e(string $texto): string
{
    return htmlspecialchars($texto);
}
```

Es solo un **nombre corto** para `htmlspecialchars`. Se usa así:

```php
<input value="<?= e($socio) ?>">
```

**Regla para el examen:** todo lo que escribió el usuario y tú vuelves a pintar, va dentro de `e( )`.

---

## BLOQUE 2: ¿Qué es una función?

Es un **trozo de código con nombre** que puedes usar muchas veces.

```php
function saludar(string $nombre): string
{
    return "Hola " . $nombre;
}

echo saludar("Ana");   // escribe: Hola Ana
```

- `function saludar` → el nombre.
- `(string $nombre)` → lo que le das (entrada).
- `: string` → lo que devuelve (salida).
- `return` → devuelve el resultado.

`e()`, `leerTexto()`, `esFechaValida()` y `formatearFecha()` son 4 funciones así. Viven en `funciones.php` y las cargas con:

```php
require_once __DIR__ . "/funciones.php";
```
(Significa: "trae aquí las funciones del otro fichero".)

---

## BLOQUE 3: ¿Qué es POST?

Un formulario HTML tiene dos formas de enviar los datos: **GET** y **POST**. Tu ejercicio usa POST:

```html
<form action="prestamo.php" method="post">
```

Cuando el usuario pulsa el botón, el navegador envía lo que escribió a `prestamo.php`. PHP lo recibe en una lista llamada **`$_POST`**.

Imagina que rellena esto:

```html
<input type="number" name="socio">      → escribe 57
<input type="date" name="recogida">     → elige 2026-12-30
```

Entonces PHP recibe:

```php
$_POST = [
    "socio" => "57",
    "recogida" => "2026-12-30"
];
```

Y tú lees cada dato con su `name`:

```php
$_POST["socio"]     // "57"
$_POST["recogida"]  // "2026-12-30"
```

**Importante:** el `name="..."` del HTML es la etiqueta con la que llega el dato. Si el input se llama `name="socio"`, lo lees con `$_POST["socio"]`.

Y siempre llega como **texto**, aunque sea un número ("57", no 57).

---

## BLOQUE 4: ¿Qué es `leerTexto()`?

Problema: la primera vez que entras a la página, **no has enviado nada**, así que `$_POST` está vacío. Si haces `$_POST["socio"]` te da error.

`leerTexto` lo soluciona: si el dato no existe, devuelve `""` (texto vacío) en vez de fallar.

```php
$socio = leerTexto($_POST, "socio");
```

Traducido: *"dame el campo socio de $_POST; si no existe, dame vacío; y quítale los espacios sobrantes"*.

---

## BLOQUE 5: ¿Cómo sabe PHP si han enviado el formulario?

```php
$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
```

- Primera vez que entras: el método es GET → `$enviado` es `false`.
- Al pulsar "Solicitar": el método es POST → `$enviado` es `true`.

Así solo validas cuando toca. Si no, al entrar por primera vez te saldrían errores sin haber escrito nada.

---

## BLOQUE 6: La lista de errores

```php
$errores = [];                          // empieza vacía
$errores["socio"] = "Está mal";         // añado un error con la etiqueta "socio"
isset($errores["socio"])                // ¿hay error de socio? → true
count($errores)                         // ¿cuántos errores hay? → 1
```

Es como una libreta donde apuntas "el campo X tiene este problema".

---

## Hasta aquí: ¿qué deberías saber?

- `e()` protege lo que pintas.
- Las funciones son trozos de código con nombre.
- `$_POST` es lo que llega del formulario, etiquetado por `name`.
- `leerTexto` lee un campo sin fallar.
- `$enviado` dice si pulsaron el botón.
- `$errores` es la libreta de problemas.

-----------------------------------------------------------------------------------------------------------------------------
