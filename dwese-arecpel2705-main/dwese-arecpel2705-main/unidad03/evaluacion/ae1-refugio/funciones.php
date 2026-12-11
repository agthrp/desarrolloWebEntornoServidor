<?php
/**
 * Funciones del refugio de animales Huellas del Sur.
 */

declare(strict_types=1);

/**
 * Escapa un texto para escribirlo de forma segura en el HTML.
 *
 * @param string $texto Texto que se va a mostrar.
 * @return string El texto con los caracteres especiales de HTML convertidos en entidades.
 */
function e(string $texto): string
{
    return htmlspecialchars($texto);
}

/**
 * Lee un campo de texto de los datos recibidos ($_GET o $_POST).
 *
 * @param array $datos Datos recibidos, normalmente $_GET o $_POST.
 * @param string $campo Nombre del campo.
 * @return string El texto sin espacios al principio ni al final, o "" si no ha llegado o no es un texto.
 */
function leerTexto(array $datos, string $campo): string
{
    $valor = $datos[$campo] ?? "";
    return is_string($valor) ? trim($valor) : "";
}

/**
 * Convierte una edad en meses en un texto para mostrar.
 *
 * Con menos de 12 meses, se muestran los meses («8 meses»); a partir de 12,
 * los años cumplidos («1 año», «3 años»).
 *
 * @param int $meses Edad del animal en meses.
 * @return string La edad en meses o en años.
 */
function textoEdad(int $meses): string
{
    // TAREA 2
    if ($meses < 12) {
        return $meses === 1 ? '1 mes' : "$meses meses";
    }

    $anios = intdiv($meses, 12);
    return $anios === 1 ? '1 anio' : "$anios años";
}

/**
 * Selecciona los animales de una especie, o todos si no se indica ninguna.
 *
 * @param array $animales Animales, con su identificador como clave.
 * @param string $especie Especie que se busca ("" para todas).
 * @return array Los animales de esa especie, con su identificador como clave.
 */
function filtrarPorEspecie(array $animales, string $especie): array
{
    // TAREA 4
    if ($especie === "") {
        return $animales;
    }
    $resultado = [];
    foreach ($animales as $id => $animal) {
        if ($animal["especie"] === $especie) {
            $resultado[$id] = $animal;
        }
    }
    return $resultado;
}
