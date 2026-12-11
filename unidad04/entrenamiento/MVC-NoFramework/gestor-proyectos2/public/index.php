<?php

// ============================================================================
// NOTA (solo comentario, no cambia el funcionamiento)
// ----------------------------------------------------------------------------
// ESTE es el punto de entrada real de la aplicación (el "router" MVC).
// La URL que hay que abrir en el navegador es:
//     http://localhost:8082/gestor-proyectos2/public/index.php
//     http://localhost:8082/gestor-proyectos2/public/index.php?action=tareas
//     http://localhost:8082/gestor-proyectos2/public/index.php?action=edittareas&id=1
//
// Fallos típicos si la app "no aparece bien" en el localhost:
//  · Abrir  /gestor-proyectos2/index.php  (el de la raíz) en vez de
//    /gestor-proyectos2/public/index.php  -> solo sale "GESTOR DE TAREAS
//    FUNCIONANDO" o un 404, porque el de la raíz es un marcador de posición.
//  · Abrir directamente  /gestor-proyectos2/app/views/editarTarea.php
//    -> sale solo el <h2>Modificar tarea</h2> y los warnings
//    "Undefined variable $tareaEditada", porque la vista es un fragmento
//    y no recibe datos si no la carga el controlador.
//  · Entrar en  ?action=edittareas  SIN  ?id=N  -> el controlador redirige
//    (302) a la lista de tareas, no se abre un formulario.
//  · Los enlaces de las vistas son relativos ("index.php?action=..."),
//    por eso la app siempre debe abrirse dentro de la carpeta /public/.
// ============================================================================

// Incluir el controlador de tareas
require_once __DIR__ . '/../app/controllers/TareaController.php';

// Incluir el controlador de usuarios
require_once __DIR__ . '/../app/controllers/UsuarioController.php';

$action = $_GET['action'] ?? 'inicio';

switch ($action) {
    case 'tareas':
        $tareaController = new TareaController();
        $tareaController->listaTareas();
        break;
    case 'altatareas':
        $tareaController = new TareaController();
        $tareaController->formNuevaTarea();
        break;
    case 'altatareasguardar':
        $tareaController = new TareaController();
        $tareaController->nuevaTareaGuardar();
        break;
    case 'edittareas':
        $tareaController = new TareaController();
        $tareaController->formModificarTarea();
        break;
    case 'edittareasguardar':
        $tareaController = new TareaController();
        $tareaController->modificarTareaGuardar();
        break;

    case 'usuarios':
        $usuarioController = new UsuarioController();
        $usuarioController->listaUsuarios();
        break;
    case 'altausuarios':
        $usuarioController = new UsuarioController();
        $usuarioController->formNuevoUsuario();
        break;
    case 'altausuariosguardar':
        $usuarioController = new UsuarioController();
        $usuarioController->nuevoUsuarioGuardar();
        break;
    default:
        // Sólo por comodidad
        $tareaController = new TareaController();
        $tareaController->listaTareas();

        $usuarioController = new UsuarioController();
        $usuarioController->listaUsuarios();
}