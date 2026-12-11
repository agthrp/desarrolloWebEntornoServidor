<?php
// constantes
const AFORO_MAXIMO = 40;
const EDAD_MINIMA = 12;

// datos 
$edad = 10;
$acompanado = false;
$tiene_abono = true;
$personas_en_piscina = 38;

echo "<h1>Piscina del polideportivo</h1>";

// condicionales
if (!$tieneAbono) {
    echo '<p>Necesitas un abono. Puedes sacarlo en la recepción.</p>';
} else {
    if ($personasEnPiscina >= AFORO_MAXIMO) {
        echo '<p>La piscina está completa. Vuelve más tarde.</p>';
    } else {
        if ($edad < EDAD_MINIMA && !$acompanado) {
            echo '<p>Los menores de ' . EDAD_MINIMA . ' años tienen que entrar acompañados.</p>';
        } else {
            $plazasLibres = AFORO_MAXIMO - $personasEnPiscina;
            echo '<p>Puede entrar. Plazas libres: ' . $plazasLibres . '.</p>';
        }
    }
}