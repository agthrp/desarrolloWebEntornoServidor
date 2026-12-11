<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController
{

    public function listaUsuarios()
    {
        $usuario = new Usuario();
        $usuarios = $usuario->todas();

        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/usuarios.php';
    }

    public function formNuevoUsuario()
    {
        // Vista!!! píntate!!!
        require_once __DIR__ . '/../views/altaUsuarios.php';
    }

    public function nuevoUsuarioGuardar() {
        // Insertar en la base de datos
        $nombre = $_POST["nombre"];
        $estado = $_POST["estado"];

        $usuario = new Usuario();
        $usuario->crear($nombre, $estado);

        // Redirigir a la vista de tareas
        header('Location: index.php?action=usuarios');
    }
}