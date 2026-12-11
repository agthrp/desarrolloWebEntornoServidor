<?php
/**
 * Solicitud de adopción de un animal del refugio (?id=), con el formulario enviado con POST.
 */

declare(strict_types=1);

require_once __DIR__ . "/datos.php";
require_once __DIR__ . "/funciones.php";

// TAREA 5: lee el identificador del animal que llega en la URL (parámetro «id»)
// y busca el animal en $animales. Si no existe o no está disponible, no hay animal.
$id = isset ($_GET["id"]) ? trim((string) $_GET["id"]) : "";
$animal = ($id !== "" && isset($animales[$id]) && $animales[$id]["disponible"] === true) ? $animales[$id] : null;
// TAREA 7: lee los campos del formulario y, si se ha enviado con POST, valídalos.
// Guarda los mensajes de error en $errores, con el nombre del campo como clave.
$errores = [];

?>
<h1>Refugio Huellas del Sur · Solicitud de adopción</h1>

<!-- TAREA 5: si no hay animal, muestra solo este mensaje y el enlace: -->
<?php if ($animal === null): ?>
<p>El animal que buscas no existe o ya no está disponible.</p>
<p><a href="animales.php">Volver al listado</a></p>

<!-- TAREA 8: si la solicitud es correcta, muestra solo esta confirmación: -->
<p>Hemos recibido tu solicitud para adoptar a NOMBRE DEL ANIMAL. Te escribiremos a CORREO.</p>

<!-- En cualquier otro caso, muestra el formulario. -->
<h2>Quiero adoptar a NOMBRE DEL ANIMAL</h2>
<!-- TAREA 6: completa el formulario: action, method y el name de cada campo.
    Envíalo a solicitud.php?id=… para no perder el animal elegido. -->
<form>
    <p>
        <label for="nombre">Tu nombre:</label>
        <input type="text" id="nombre" required>
        <!-- TAREA 8: repinta el valor y muestra aquí su mensaje de error. -->
    </p>
    <p>
        <label for="edad">Tu edad:</label>
        <input type="number" id="edad" required>
        <!-- TAREA 8: repinta el valor y muestra aquí su mensaje de error. -->
    </p>
    <p>
        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" required>
        <!-- TAREA 8: repinta el valor y muestra aquí su mensaje de error. -->
    </p>
    <p>
        <label for="vivienda">Vivienda:</label>
        <select id="vivienda">
            <option value="">Elige…</option>
            <!-- TAREA 6: una opción por cada vivienda de la constante VIVIENDAS. -->
            <!-- TAREA 8: marca con selected la opción elegida. -->
        </select>
        <!-- TAREA 8: muestra aquí su mensaje de error. -->
    </p>
    <p>
        <label><input type="checkbox" id="acepta"> Acepto las condiciones de adopción del refugio</label>
        <!-- TAREA 8: márcala con checked si estaba marcada y muestra aquí su mensaje de error. -->
    </p>
    <p><button type="submit">Enviar solicitud</button></p>
</form>
