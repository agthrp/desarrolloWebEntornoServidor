<!--
El huerto urbano del barrio tiene 12 parcelas, numeradas del 1 al 12, y un depósito con 50 litros de agua. Cada parcela necesita 6 litros. Las parcelas cuyo número es múltiplo de 4 están en barbecho (descansan) y no se riegan. Cuando el agua que queda no llega para una parcela entera, se para el riego.

Escribe riego.php, que recorra las parcelas e indique qué pasa con cada una y, al final, cuántas se han regado.

Ejemplo (código fuente que debe recibir el navegador)

<h1>Riego del huerto urbano</h1>
<p>Parcela 1: regada. Quedan 44 litros.</p>
<p>Parcela 2: regada. Quedan 38 litros.</p>
<p>Parcela 3: regada. Quedan 32 litros.</p>
<p>Parcela 4: en barbecho.</p>
<p>Parcela 5: regada. Quedan 26 litros.</p>
<p>Parcela 6: regada. Quedan 20 litros.</p>
<p>Parcela 7: regada. Quedan 14 litros.</p>
<p>Parcela 8: en barbecho.</p>
<p>Parcela 9: regada. Quedan 8 litros.</p>
<p>Parcela 10: regada. Quedan 2 litros.</p>
<p>Parcela 11: no queda agua suficiente. Se para el riego.</p>
<p>Parcelas regadas: 8</p>
-->

<?php
$parcelas = 12;
$agua = 50;
$litrosPorParcela = 6;
$parcelasRegadas = 0;
?>
<h1>Riego del huerto urbano</h1>
<?php for ($i = 1; $i <= $parcelas; $i++): ?>
    <?php if ($i % 4 == 0): ?>
        <p>Parcela <?= $i ?>: en barbecho.</p>
    <?php elseif ($agua >= $litrosPorParcela): ?>
        <?php
            $agua -= $litrosPorParcela;
            $parcelasRegadas++;
        ?>
        <p>Parcela <?= $i ?>: regada. Quedan <?= $agua ?> litros.</p>
    <?php else: ?>
        <p>Parcela <?= $i ?>: no queda agua suficiente. Se para el riego.</p>
        <?php break; ?>
    <?php endif; ?>
<?php endfor; ?>
<p>Parcelas regadas: <?= $parcelasRegadas ?></p> 