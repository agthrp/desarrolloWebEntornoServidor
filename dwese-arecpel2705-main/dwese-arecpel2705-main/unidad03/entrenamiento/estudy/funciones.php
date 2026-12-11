<?php
declare(strict_types=1);

function e(string $texto): string
{
    return htmlspecialchars($texto);
}

function leerTexto(array $datos, string $campo): string
{
    $valor = $datos[$campo] ?? "";
    return is_string($valor) ? trim($valor) : "";
}