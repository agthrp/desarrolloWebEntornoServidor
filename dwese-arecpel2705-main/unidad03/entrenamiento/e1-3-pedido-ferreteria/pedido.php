<!--
La Ferretería El Clavo permite consultar el estado de un pedido en su web. La ficha del pedido muestra siempre su número y el cliente, y después un bloque distinto según el estado:
Estado ($estado) 	Qué se muestra
"preparacion" 	Un párrafo de clase estado preparacion: «En preparación. Te avisaremos cuando esté listo.»
"listo" 	Un párrafo de clase estado listo («Listo para recoger.»), el horario de recogida y un enlace a como-llegar.html
"entregado" 	Un párrafo de clase estado entregado con la fecha de entrega
Cualquier otro valor 	Un párrafo de clase estado: «Estado desconocido. Llámanos al 952 000 000.»

Escribe pedido.php con los datos del pedido P-2045, de Rafael Moreno, en estado "listo", con la fecha de entrega 21/11/2026. Escribe la decisión en la parte de HTML con la sintaxis alternativa.

Ejemplo (código fuente que debe recibir el navegador)

<h1>Pedido P-2045</h1>
<p>Cliente: Rafael Moreno</p>
<p class="estado listo">Listo para recoger.</p>
<p>Horario de recogida: de lunes a sábado, de 9:00 a 14:00.</p>
<p><a href="como-llegar.html">Cómo llegar a la tienda</a></p>
<p>Ferretería El Clavo</p>

Con el estado "entregado":

<h1>Pedido P-2045</h1>
<p>Cliente: Rafael Moreno</p>
<p class="estado entregado">Entregado el 21/11/2026.</p>
<p>Ferretería El Clavo</p>
-->

<?php
$pedido = 'P-2045';
$cliente = 'Rafael Moreno';
$estado = 'listo';
$fecha_entrega = '21/11/2026';
?>

<h1>Pedido <?= $pedido ?></h1>
<p>Cliente: <?= $cliente ?></p>

<?php if ($estado === 'preparacion'): ?>
<p class="estado preparacion">En preparación. Te avisaremos cuando esté listo.</p>
<?php elseif ($estado === 'listo'): ?>
<p class="estado listo">Listo para recoger.</p>

<p>Horario de recogida: de lunes a sábado, de 9:00 a 14:00.</p>
<p><a href="como-llegar.html">Cómo llegar a la tienda</a></p>
<?php elseif ($estado === 'entregado'): ?>
<p class="estado entregado">Entregado el <?= $fecha_entrega ?>.</p>

<?php else: ?>
<p class="estado">Estado desconocido. Llámanos al 952 000 000.</p>
<?php endif; ?>
