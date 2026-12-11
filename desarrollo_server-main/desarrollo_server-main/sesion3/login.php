<?php
    // Iniciar la sesión
    session_start();

    $user = $_POST["user"];
    $password = $_POST["password"];

    if ($user === "admin" && $password === "1234") {
        // Guarda las credenciales en sesión
        $_SESSION['usuario'] = $user;
        $_SESSION['contraseña'] = $password;

        header("Location: home.php");
        exit;
    } else {
        header("Location: error.html");
        exit;
    }