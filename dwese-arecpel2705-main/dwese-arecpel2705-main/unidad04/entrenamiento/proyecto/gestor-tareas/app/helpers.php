<?php
/**
 * Funciones de apoyo del gestor.
 */

declare(strict_types=1);

/**
 * Escapa un texto para mostrarlo en HTML, también dentro de un atributo.
 *
 * @param string $texto Texto que se va a mostrar.
 * @return string El texto con los caracteres especiales de HTML escapados.
 */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
}

/**
 * Carga una vista y le pasa las variables indicadas.
 *
 * @param string $nombreRuta Nombre de la vista con puntos, por ejemplo "tareas.index".
 * @param array<string, mixed> $datos Variables que estarán disponibles en la vista.
 */
function view(string $nombreRuta, array $datos = []): void
{
    extract($datos);
    $ruta = __DIR__ . "/../resources/views/" . str_replace(".", "/", $nombreRuta) . ".php";
    require $ruta;
}
