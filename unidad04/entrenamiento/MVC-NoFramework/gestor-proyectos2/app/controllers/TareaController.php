<?php

require_once __DIR__ . '/../models/Tarea.php';

class TareaController
{

    public function listaTareas()
    {
        $tarea = new Tarea();
        $tareas = $tarea->todas();

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/tareas.php';
    }

    public function formNuevaTarea()
    {
        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/altaTareas.php';
    }

    public function nuevaTareaGuardar() {
        // Insertar en la base de datos
        $nombre = $_POST["nombre"];
        $estado = $_POST["estado"];

        $tarea = new Tarea();
        $tarea->crear($nombre, $estado);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas');
    }

    public function formModificarTarea()
    {
        $id = $_GET['id'] ?? null;

        $tarea = new Tarea();
        $tareaEditada = $tarea->buscar($id);

        if ($tareaEditada === false) {
            header('Location: index.php?action=tareas');
            exit;
        }

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/editarTarea.php';
    }

    public function modificarTareaGuardar() {
        // Actualizar en la base de datos
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $estado = $_POST["estado"];

        $tarea = new Tarea();
        $tarea->editar($id, $nombre, $estado);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas');
        exit;
    }
}
