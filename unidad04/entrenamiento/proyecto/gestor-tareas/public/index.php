<?php
/**
 * Punto de entrada de la lista de tareas (etapa 2): carga las clases y llama al controlador.
 */

declare(strict_types=1);

require_once __DIR__ . "/../app/helpers.php";
require_once __DIR__ . "/../app/Models/Estado.php";
require_once __DIR__ . "/../app/Models/Usuario.php";
require_once __DIR__ . "/../app/Models/Prioridad.php";
require_once __DIR__ . "/../app/Models/TareaNoEncontradaException.php";
require_once __DIR__ . "/../app/Models/Tarea.php";
require_once __DIR__ . "/../app/Http/Controllers/Controller.php";
require_once __DIR__ . "/../app/Http/Controllers/TareaController.php";

$controlador = new TareaController();
$controlador->index();
