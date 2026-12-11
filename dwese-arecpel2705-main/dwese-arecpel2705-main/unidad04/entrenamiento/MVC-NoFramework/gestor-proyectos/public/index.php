<?php

// Incluir los controladores
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/TareaController.php';
require_once __DIR__ . '/../app/controllers/UsuarioController.php';

session_start();

$action = "";
if (isset($_GET['action'])) {
    $action = $_GET['action'];
}

switch ($action) {
    case 'home.index':
        $homeController = new HomeController();
        $homeController->index();
        break;
    case 'dashboard.index':
        $dashboardController = new DashboardController();
        $dashboardController->index();
        break;

    case 'auth.form':
        $authController = new AuthController();
        $authController->form();
        break;
    case 'auth.login':
        $authController = new AuthController();
        $authController->login();
        break;
    case 'auth.logout':
        $authController = new AuthController();
        $authController->logout();
        break;

    case 'tareas.index':
        $tareaController = new TareaController();
        $tareaController->index();
        break;
    case 'tareas.create':
        $tareaController = new TareaController();
        $tareaController->create();
        break;
    case 'tareas.store':
        $tareaController = new TareaController();
        $tareaController->store();
        break;
    case 'tareas.show':
        $tareaController = new TareaController();
        $tareaController->show();
        break;
    case 'tareas.edit':
        $tareaController = new TareaController();
        $tareaController->edit();
        break;
    case 'tareas.update':
        $tareaController = new TareaController();
        $tareaController->update();
        break;
    case 'tareas.destroy':
        $tareaController = new TareaController();
        $tareaController->destroy();
        break;

    case 'usuarios.index':
        $usuarioController = new UsuarioController();
        $usuarioController->index();
        break;

    default:
        // Sólo por comodidad
        $homeController = new HomeController();
        $homeController->index();
}