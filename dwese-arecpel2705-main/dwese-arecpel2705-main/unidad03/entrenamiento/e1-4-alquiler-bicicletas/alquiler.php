<!--
Un puesto del paseo marítimo alquila bicicletas por horas: las de paseo cuestan 4 €/h; 
las de montaña, 6 €/h; las eléctricas, 9 €/h, y las infantiles, 3 €/h. El tipo se guarda 
sin tildes: "paseo", "montana", "electrica" o "infantil".

    Escribe alquiler.php, que obtenga el precio por hora con match y calcule el importe 
    de alquilar una bicicleta eléctrica 3 horas. Si el tipo no existe, muestra un mensaje 
    en lugar del importe.
    Un compañero ha escrito el mismo cálculo con switch, pero tiene un error. Copia su 
    programa en alquiler-switch.php, predice en respuestas.md qué mostrará para una 
    bicicleta de montaña, ejecútalo y corrígelo.


Ejemplo (código fuente de alquiler.php)

<h1>Alquiler de bicicletas del paseo marítimo</h1>
<p>Bicicleta electrica: 3 h × 9 €/h = 27 €</p>

Con el tipo "patinete":

<h1>Alquiler de bicicletas del paseo marítimo</h1>
<p>No tenemos bicicletas de tipo «patinete».</p>
-->

<?php
// datos
$tipo = "electrica";
$horas = 3;

$precioHora = match ($tipo) {
    "paseo" => 4,
    "montana" => 6,
    "electrica" => 9,
    "infantil" => 3,
    default => null
};

$importe = $horas * $precioHora;
?>

<h1>Alquiler de bicicletas del paseo marítimo</h1>
<?php if ($precioHora === null): ?>

<p>No tenemos bicicletas de tipo «<?= $tipo ?>».</p>
<?php else: ?>

<p>Bicicleta <?= $tipo ?>: <?= $horas ?> h × <?= 
$precioHora ?> €/h = <?= $importe ?> €</p>

<?php endif; ?>