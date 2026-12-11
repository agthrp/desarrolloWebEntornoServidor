<?php

// ============================================================================
// NOTA (solo comentario, no cambia el funcionamiento)
// ----------------------------------------------------------------------------
// Este fichero de la RAÍZ del proyecto es un simple marcador de posición:
// NO es la aplicación. La entrada real (el "router" MVC) es public/index.php.
//
// URL correcta:  http://localhost:8082/gestor-proyectos2/public/index.php
//   · sin ?action              -> tablas de tareas + usuarios
//   · ?action=tareas           -> solo la tabla de tareas
//   · ?action=edittareas&id=N  -> formulario "Modificar tarea"  (id obligatorio)
//   · ?action=usuarios         -> solo la tabla de usuarios
//
// POR QUÉ SALEN COSAS RARAS EN EL NAVEGADOR:
//  1) Si abres este index.php de la raíz solo verás el texto
//     "GESTOR DE TAREAS FUNCIONANDO" (o un 404 si el fichero no existe).
//  2) Si lo que ves es un <h2>Modificar tarea</h2> y nada más, estás abriendo
//     directamente una VISTA (app/views/editarTarea.php). Las vistas son
//     fragmentos: necesitan que el controlador les pase $tareaEditada.
//     Abiertas a pelo dan: "Warning: Undefined variable $tareaEditada".
//  3) Los enlaces de las vistas son RELATIVOS ("index.php?action=..."),
//     por eso la app siempre hay que abrirla DENTRO de /public/.
//     Si se abre desde la raíz, el enlace "Modificar" se lleva al
//     index.php de la raíz en vez de al router.
// ============================================================================

echo "GESTOR DE TAREAS FUNCIONANDO";
?>