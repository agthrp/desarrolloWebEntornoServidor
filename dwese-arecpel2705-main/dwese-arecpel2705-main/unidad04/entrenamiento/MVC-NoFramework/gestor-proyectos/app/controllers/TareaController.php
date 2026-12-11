<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Tarea.php';
require_once __DIR__ . '/../models/Usuario.php';

class TareaController extends BaseController
{
    public function index()
    {
        $this->requireLogin();

        $tarea = new Tarea();
        $tareas = $tarea->getAll();

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/tareas/index.php';
    }

    public function create()
    {
        $this->requireLogin();

        $usuario = new Usuario();
        $usuarios = $usuario->getAll();

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/tareas/create.php';
    }

    public function store()
    {
        $this->requireLogin();

        // Insertar en la base de datos
        $nombre = $_POST["nombre"];
        $estado = $_POST["estado"];
        $usuario_id = $_POST["usuario_id"];

        $tarea = new Tarea();
        $tarea->create($nombre, $estado, $usuario_id);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas.index');
        exit();
    }

    public function show()
    {
        $this->requireLogin();

        $id = $_GET['id'];

        // Obtener el modelo
        $tarea = new Tarea();
        $t = $tarea->find($id);

        $nombre = $t["nombre"];
        $estado = $t["estado"];

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/tareas/show.php';
    }

    public function edit()
    {
        $this->requireLogin();

        $id = $_GET['id'];

        // Obtener el modelo
        $tarea = new Tarea();
        $t = $tarea->find($id);

        $nombre = $t["nombre"];
        $estado = $t["estado"];

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/tareas/edit.php';
    }

    public function update()
    {
        $this->requireLogin();

        // Insertar en la base de datos
        $id = $_GET["id"];
        $nombre = $_POST["nombre"];
        $estado = $_POST["estado"];

        $tarea = new Tarea();
        $tarea->update($id, $nombre, $estado);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas.index');
        exit();
    }

    public function destroy() 
    {
        $this->requireLogin();
        
        $id = $_GET["id"];

        $tarea = new Tarea();
        $tarea->delete($id);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=tareas.index');
        exit();
    }
}