<?php

require_once __DIR__ . '/../models/Usuario.php';

class AuthController
{

    public function form()
    {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login()
    {
        // Obtener los parámetros POST: user y password
        $user = $_POST["user"];
        $password = $_POST["password"];

        $usuario = new Usuario();
        $usuarioLogado = $usuario->findByUserPassword($user, $password);

        // Consultar al modelo si existe un registro con esos parámetros
        if ($usuarioLogado) {
            // Guardar las credenciales en sesión
            $_SESSION['id'] = $usuarioLogado["id"];
            $_SESSION['user'] = $usuarioLogado["user"];
            $_SESSION['rol_id'] = $usuarioLogado["rol_id"];
            
            // Ir a la vista Dashboard
            header('Location: index.php?action=dashboard.index');
            exit();
        }
        else {
            // Volver a la vista de login o a vista de error
            header('Location: index.php?action=auth.form');
            exit();
        }
    }

    public function logout()
    {
        // Destruir la sesión
        session_destroy();
        // Ir a la vista de Home
        header('Location: index.php?action=home.index');
        exit();
    }
}