<?php

require_once __DIR__ . '/../models/Tarea.php';

class TareaController
{

    public function index()
    {
        $tarea = new Tarea();
        $tareas = $tarea->todas();

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/index.php';
    }

    public function create()
    {
        $usuario = new Usuario();
        $usuarios = $usuario->getAll();

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/tareas/create.php';
    }

    public function store()
    {
        // Insertar en la base de datos
        $nombre = $_POST["nombre"];
        $estado = $_POST["estado"];
        $usuario_id = $_POST["usuario_id"];

        $tarea = new Tarea();
        $tarea->crear($nombre, $estado);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas.index');
        exit; // poner siempre
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        // obtener el modelo
        $tarea = new Tarea();
        $tareaModificada = $tarea->find($id);

        if ($tareaModificada === false) {
            header('Location: index.php?action=tareas');
            exit;
        }

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/edit.php';

        /* 
        $id = $_GET['id'];

        // Obtener el modelo
        $tarea = new Tarea();
        $t = $tarea->find($id);

        $nombre = $t["nombre"];
        $estado = $t["estado"];

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/tareas/edit.php';
        */
    }

    public function update()
    {
        // Actualizar en la base de datos
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $estado = $_POST["estado"];

        $tarea = new Tarea();
        $tarea->update($id, $nombre, $estado);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas.index');
        exit; // poner siempre

        /* 
        // Insertar en la base de datos
        $id = $_GET["id"];
        $nombre = $_POST["nombre"];
        $estado = $_POST["estado"];

        $tarea = new Tarea();
        $tarea->update($id, $nombre, $estado);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas.index');
        exit();
        */
    }

    public function show()
    {
        $id = $_GET['id'];

        // Obtener el modelo
        $tarea = new Tarea();
        $tareaVista = $tarea->find($id);

        $nombre = $tareaVista["nombre"];
        $estado = $tareaVista["estado"];

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/show.php';

        /* 
        $id = $_GET['id'];

        // Obtener el modelo
        $tarea = new Tarea();
        $t = $tarea->find($id);

        $nombre = $t["nombre"];
        $estado = $t["estado"];

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/tareas/show.php';
        */
    }
    public function destroy()
    {
        $id = $_GET["id"];

        $tarea = new Tarea();
        $tarea->delete($id);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas.index');
        exit();
    }

}