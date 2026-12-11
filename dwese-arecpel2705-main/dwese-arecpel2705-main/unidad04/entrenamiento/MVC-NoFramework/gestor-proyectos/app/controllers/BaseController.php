<?php

class BaseController {

    protected function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=auth.form");
            exit;
        }
    }

    protected function isAdmin()
    {
        return $_SESSION["rol_id"] === "1";
    }
}