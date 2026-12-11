<!-- Para entrar en la piscina del polideportivo municipal hay que cumplir tres condiciones:

    Tener abono.
    Que la piscina no esté completa: el aforo máximo es de 40 personas.
    Tener 12 años o más, o ir acompañado de un adulto.

    Escribe acceso.php, que diga si una persona puede entrar o no. Usa constantes para el aforo máximo y la edad mínima, y estos datos: 10 años, sin acompañante, con abono y 38 personas en la piscina.
    Escribe acceso-motivo.php, que diga por qué no puede entrar (o, si puede, cuántas plazas libres quedan). Los mensajes son:
        «Necesitas un abono. Puedes sacarlo en la recepción.»
        «La piscina está completa. Vuelve más tarde.»
        «Los menores de 12 años tienen que entrar acompañados.»
        «Puede entrar. Plazas libres: N.»

Ejemplo (código fuente de acceso.php y de acceso-motivo.php, con los datos del enunciado)

<h1>Piscina del polideportivo</h1>
<p>Lo sentimos: no puede entrar.</p>

<h1>Piscina del polideportivo</h1>
<p>Los menores de 12 años tienen que entrar acompañados.</p>
-->

<?php
// constantes
const AFORO_MAXIMO = 40;
const EDAD_MINIMA = 12;

// datos de la persona
$edad = 10;
$acompanado = false;
$tiene_abono = true;
$personas_en_piscina = 38;

echo "<h1>Piscina del polideportivo</h1>";

// condicional
if ($tiene_abono && $personas_en_piscina < AFORO_MAXIMO && ($edad >= EDAD_MINIMA || $acompanado)) {
    echo "<p>Puede entrar.</p>";
} else {
    echo "<p>Lo sentimos: no puede entrar.</p>";
}
?>