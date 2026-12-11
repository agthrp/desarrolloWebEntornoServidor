<?php

class UsuarioController extends BaseController
{
    public function index()
    {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            // Redirigir a una página de error o mostrar un mensaje de acceso denegado
            header("Location: index.php?action=error.accessDenied");
            exit;
        } else {
            http_response_code(403);
        }
    }

    public function create()
    {
        $this->requireLogin();
        // Aquí puedes agregar la lógica para mostrar el formulario de creación de usuario
        require_once __DIR__ . '/../views/usuario/create.php';
    }

    public function store()
    {
        $this->requireLogin();
        // Aquí puedes agregar la lógica para almacenar un nuevo usuario en la base de datos
        // Por ejemplo, podrías obtener los datos del formulario y pasarlos a un modelo para guardarlos
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];
        $password = $_POST["password"];

        // Aquí deberías llamar a un modelo para guardar el usuario en la base de datos
        // Por ejemplo:
        // $usuarioModel = new Usuario();
        // $usuarioModel->create($nombre, $email, $password);

        // Redirigir a la lista de usuarios después de guardar
        header('Location: index.php?action=usuario.index');
        exit();
    }

    public function show()
    {
        $this->requireLogin();
        // Aquí puedes agregar la lógica para mostrar los detalles de un usuario específico
        // Por ejemplo, podrías obtener el ID del usuario desde la URL y pasarlo a un modelo para obtener los datos
        $id = $_GET['id'];

        // Aquí deberías llamar a un modelo para obtener los datos del usuario
        // Por ejemplo:
        // $usuarioModel = new Usuario();
        // $usuario = $usuarioModel->find($id);

        // Luego pasar los datos a la vista
        require_once __DIR__ . '/../views/usuario/show.php';
    }

    public function edit()
    {
        $this->requireLogin();
        // Aquí puedes agregar la lógica para mostrar el formulario de edición de un usuario específico
        // Por ejemplo, podrías obtener el ID del usuario desde la URL y pasarlo a un modelo para obtener los datos
        $id = $_GET['id'];

        // Aquí deberías llamar a un modelo para obtener los datos del usuario
        // Por ejemplo:
        // $usuarioModel = new Usuario();
        // $usuario = $usuarioModel->find($id);

        // Luego pasar los datos a la vista
        require_once __DIR__ . '/../views/usuario/edit.php';
    }

    public function update()
    {
        $this->requireLogin();
        // Aquí puedes agregar la lógica para actualizar un usuario específico en la base de datos
        // Por ejemplo, podrías obtener los datos del formulario y pasarlos a un modelo para actualizarlos
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];
        $password = $_POST["password"];

        // Aquí deberías llamar a un modelo para actualizar el usuario en la base de datos
        // Por ejemplo:
        // $usuarioModel = new Usuario();
        // $usuarioModel->update($id, $nombre, $email, $password);

        // Redirigir a la lista de usuarios después de actualizar
        header('Location: index.php?action=usuario.index');
        exit();
    }

    public function delete()
    {
        $this->requireLogin();
        // Aquí puedes agregar la lógica para eliminar un usuario específico de la base de datos
        // Por ejemplo, podrías obtener el ID del usuario desde la URL y pasarlo a un modelo para eliminarlo
        $id = $_GET['id'];

        // Aquí deberías llamar a un modelo para eliminar el usuario de la base de datos
        // Por ejemplo:
        // $usuarioModel = new Usuario();
        // $usuarioModel->delete($id);

        // Redirigir a la lista de usuarios después de eliminar
        header('Location: index.php?action=usuario.index');
        exit();
    }


}
