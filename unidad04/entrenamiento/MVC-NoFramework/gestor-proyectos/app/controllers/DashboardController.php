<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Tarea.php';

class DashboardController extends BaseController
{
    public function index()
    {
        $this->requireLogin();
        
        $usuario_id = $_SESSION['id'];
        $tarea = new Tarea();
        $tareas = $tarea->getByUsuario($usuario_id);

        $user = $_SESSION["user"];

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}