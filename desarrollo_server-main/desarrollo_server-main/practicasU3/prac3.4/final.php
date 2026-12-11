<?php
    $nombre = htmlspecialchars(trim($_GET["nombre"] ?? ""));

    echo "<h2>Gracias por su visita, $nombre</h2>";
?>
