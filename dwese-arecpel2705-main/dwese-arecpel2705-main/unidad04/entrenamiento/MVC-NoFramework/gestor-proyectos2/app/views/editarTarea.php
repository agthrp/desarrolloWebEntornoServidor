<?php
// ============================================================================
// NOTA (solo comentario, no cambia el funcionamiento)
// ----------------------------------------------------------------------------
// Este <h2>Modificar tarea</h2> es lo ÚNICO que se ve si esta vista se abre
// directamente en el navegador, por ejemplo:
//     http://localhost:8082/gestor-proyectos2/app/views/editarTarea.php
// Motivo: esta fichero es un FRAGMENTO de vista, no una página. Usa la
// variable $tareaEditada, que la prepara el controlador
// TareaController::formModificarTarea() (que además hace el SELECT por id
// y, si la tarea no existe, redirige a la lista).
// Abierta a pelo el navegador muestra el h2 y warnings del tipo
//     Warning: Undefined variable $tareaEditada
//     Warning: Trying to access array offset on value of type null
//
// La forma correcta de llegar aquí es:
//     index.php?action=edittareas&id=N   (el id es obligatorio)
// es decir, siempre desde public/index.php.
// ============================================================================
?>
<h2>Modificar tarea</h2>

<form method="POST" action="index.php?action=edittareasguardar">
    <input type="hidden" name="id" value="<?= $tareaEditada["id"] ?>">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?= $tareaEditada["nombre"] ?>" required><br><br>

    <label>Estado:</label><br>
    <input type="text" name="estado" value="<?= $tareaEditada["estado"] ?>" required><br><br>

    <button type="submit">Guardar cambios</button>
</form>
