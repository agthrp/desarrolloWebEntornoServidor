<?php
declare(strict_types=1);

// e() = escapar. Convierte < > " en texto inofensivo.
// Se usa SIEMPRE que se pinta algo que escribió el usuario (evita que meta código HTML/JavaScript).
function e(string $texto): string
{
    return htmlspecialchars($texto);
}

// Lee UN campo de texto de $_POST o $_GET sin que falle si no existe.
function leerTexto(array $datos, string $campo): string
{
    // "??" significa: si no existe el campo, usa "" (vacío).
    $valor = $datos[$campo] ?? "";
    // Si es un texto, le quita los espacios de los extremos (trim). Si no lo es, devuelve "".
    return is_string($valor) ? trim($valor) : "";
}

// Lee un campo que llega como LISTA (por ejemplo cantidad[P01], cantidad[P02]).
function leerLista(array $datos, string $campo): array
{
    // Si no existe, usa una lista vacía [].
    $valor = $datos[$campo] ?? [];
    // Comprueba que de verdad sea una lista. Alguien podría manipular el formulario y mandar un texto.
    return is_array($valor) ? $valor : [];
}

// Convierte 7.5 en "7,50 €": 2 decimales, coma para los decimales, punto para los miles.
function formatearEuros(float $importe): string
{
    return number_format($importe, 2, ",", ".") . " €";
}

// Devuelve solo las plantas que coinciden con el tipo pedido.
// $plantas = el catálogo completo. $tipo = el filtro ("" = sin filtro, o "interior", "exterior"...).
function filtrarPorTipo(array $plantas, string $tipo): array
{
    $resultado = [];   // aquí guardaremos las plantas que pasen el filtro
    foreach ($plantas as $codigo => $planta) {
        // Pasa si no hay filtro ("" = todas) o si el tipo de la planta coincide con el filtro
        if ($tipo === "" || $planta["tipo"] === $tipo) {
            // Se guarda con su MISMO código como clave (P01, P05...), no con 0, 1, 2...
            // Así luego name="cantidad[<?= $codigo ?>]" sigue funcionando.
            $resultado[$codigo] = $planta;
        }
    }
    return $resultado;   // devuelve el catálogo ya filtrado
}

// Prepara las líneas de la factura: una por cada planta pedida.
// $plantas = el catálogo. $cantidades = solo las plantas con unidades, por ejemplo ["P01" => 2].
function calcularLineas(array $plantas, array $cantidades): array
{
    $lineas = [];   // aquí iremos guardando las líneas
    foreach ($cantidades as $codigo => $unidades) {
        // Busca el precio en el catálogo usando el código como clave
        $precio = $plantas[$codigo]["precio"];
        // "[]" añade un elemento nuevo al final de la lista
        $lineas[] = [
            "nombre" => $plantas[$codigo]["nombre"],
            "unidades" => $unidades,
            "precio" => $precio,
            "importe" => $unidades * $precio,   // importe de la línea = unidades × precio
        ];
    }
    return $lineas;   // devuelve todas las líneas a quien llamó a la función
}