<?php

require_once __DIR__ . '/../models/Tarea.php';

class DashboardController
{
    public function index()
    {
        $id_usuario = $_SESSION["id"];
        $tarea = new Tarea();
        $tareas = $tarea->getByUsuario($id_usuario);

        $user = $_SESSION["user"];

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}