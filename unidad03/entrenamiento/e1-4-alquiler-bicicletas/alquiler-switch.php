
<?php
// Precio por hora de una bicicleta con switch (tiene un error).

$tipo = "montana";

switch ($tipo) {
    case "paseo":
        $precioHora = 4;
        break;
    case "montana":
        $precioHora = 6;
        break; // no habia break
    case "electrica":
        $precioHora = 9;
        break;
    case "infantil":
        $precioHora = 3;
        break;
    default:
        $precioHora = 0;
}

echo "<p>Bicicleta $tipo: $precioHora €/h</p>\n";
?>
