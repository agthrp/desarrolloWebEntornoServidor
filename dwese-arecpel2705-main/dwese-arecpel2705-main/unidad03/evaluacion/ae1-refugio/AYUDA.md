# Ayuda

## Datos que llegan del navegador

| Expresión | Para qué sirve |
|---|---|
| `$_GET["nombre"]` | Un parámetro de la URL (`pagina.php?nombre=valor`). |
| `$_POST["nombre"]` | Un campo de un formulario enviado con `method="post"`. |
| `$_SERVER["REQUEST_METHOD"]` | El método de la petición: `"GET"` o `"POST"`. |
| `isset($array["clave"])` | `true` si la clave existe (por ejemplo, una casilla marcada). |
| `$valor ?? "por defecto"` | El valor, o el de la derecha si no existe o es `null`. |

## Funciones

| Función | Qué devuelve |
|---|---|
| `count($array)` | El número de elementos. |
| `in_array($valor, $array, true)` | `true` si el valor está en el array (comparación estricta). |
| `array_key_exists($clave, $array)` | `true` si el array tiene esa clave. |
| `array_column($array, "clave")` | Un array con los valores de esa clave de cada elemento. |
| `array_unique($array)` | El array sin valores repetidos. |
| `intdiv($a, $b)` | La división entera: `intdiv(14, 12)` es `1`. |
| `$a % $b` | El resto de la división: `14 % 12` es `2`. |
| `urlencode($texto)` | El texto preparado para ir en una URL. |
| `mb_strlen($texto)` | El número de caracteres. |
| `filter_var($valor, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])` | El número como `int`, o `false` si no es un entero o es menor que el mínimo (también admite `max_range`). |
| `filter_var($valor, FILTER_VALIDATE_EMAIL)` | El correo, o `false` si no tiene un formato válido. |

## Sintaxis alternativa en el HTML

```php
<?php if ($condicion): ?>
    …
<?php elseif ($otra): ?>
    …
<?php else: ?>
    …
<?php endif; ?>

<?php foreach ($lista as $clave => $valor): ?>
    …
<?php endforeach; ?>

<?= e($texto) ?>
```

## Cómo probar

- El listado: `http://localhost:8082/animales.php`.
- Para comprobar la validación del servidor, quita los atributos `required` y cambia los `type` o los `value` con las herramientas para desarrolladores (`F12`).
