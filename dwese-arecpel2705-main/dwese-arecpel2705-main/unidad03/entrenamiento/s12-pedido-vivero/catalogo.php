<?php
declare(strict_types=1);

// Traigo los datos (plantas, tipos, constantes) y las funciones
require_once __DIR__ . "/datos.php";
require_once __DIR__ . "/funciones.php";

// Leo el filtro de la URL (catalogo.php?tipo=aromatica). Va por GET.
$tipo = leerTexto($_GET, "tipo");

// Si el tipo no existe (alguien escribió ?tipo=loquesea), lo ignoro y muestro todas
if (!array_key_exists($tipo, TIPOS)) {
    $tipo = "";
}

// Filtro ANTES de pintar: aquí quedan solo las plantas que hay que mostrar
$plantasMostradas = filtrarPorTipo(PLANTAS, $tipo);
?>
<h1>Vivero El Trapiche · Tienda</h1>
<nav>
    <?php if ($tipo === ""): ?>
        <!-- Sin filtro: "Todas" es la página actual, va en negrita y sin enlace -->
        <strong>Todas</strong>
    <?php else: ?>
        <a href="catalogo.php">Todas</a>
    <?php endif; ?>
    <?php foreach (TIPOS as $clave => $texto): ?>
        <?php if ($tipo === $clave): ?>
            <!-- El tipo activo: negrita y sin enlace -->
            <strong><?= $texto ?></strong>
        <?php else: ?>
            <!-- Los demás: enlaces que ponen ?tipo=... en la URL -->
            <a href="catalogo.php?tipo=<?= $clave ?>"><?= $texto ?></a>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
<!-- El formulario se envía por POST a otro fichero: pedido.php -->
<form action="pedido.php" method="post">
    <table>
        <tr>
            <th>Planta</th>
            <th>Precio</th>
            <th>Unidades</th>
        </tr>
        <?php foreach ($plantasMostradas as $codigo => $planta): ?>
            <tr>
                <!-- for e id iguales: al pulsar el nombre se selecciona el campo -->
                <td><label for="<?= $codigo ?>"><?= $planta["nombre"] ?></label></td>
                <td><?= formatearEuros($planta["precio"]) ?></td>
                <!-- cantidad[P01]: PHP lo recibe como lista $_POST["cantidad"] con el código como clave -->
                <td><input type="number" id="<?= $codigo ?>" name="cantidad[<?= $codigo ?>]" value="0" min="0"
                        max="<?= MAX_UNIDADES ?>"></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p>
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
    </p>
    <p>
        Entrega:
        <!-- Mismo name="entrega": solo se puede elegir uno. "checked" = marcado por defecto -->
        <label><input type="radio" name="entrega" value="tienda" checked> Recogida en el vivero</label>
        <label><input type="radio" name="entrega" value="domicilio"> A domicilio (<?= formatearEuros(COSTE_ENVIO) ?>;
            gratis desde <?= number_format(ENVIO_GRATIS_DESDE, 0) ?> €)</label>
    </p>
    <p>
        <label for="cp">Código postal (solo para la entrega a domicilio):</label>
        <!-- maxlength="5": el navegador no deja escribir más de 5 caracteres -->
        <input type="text" id="cp" name="cp" maxlength="5">
    </p>
    <p><button type="submit">Hacer el pedido</button></p>
</form>