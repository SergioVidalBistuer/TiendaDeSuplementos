<?php
require_once __DIR__ . '/../models/Usuario.php';

class AdminUsuarioController
{
    public function index()
    {
        // Seguridad
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        $usuarioModel = new Usuario();
        $usuarios = $usuarioModel->getAll();

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/admin/usuarios/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    public function crear()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/admin/usuarios/crear.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    public function guardar()
    {
        if ($_POST) {
            $usuarioModel = new Usuario();
            $usuarioModel->crearAdmin([
                'nombre'     => $_POST['nombre'],
                'apellidos'  => $_POST['apellidos'],
                'email'      => $_POST['email'],
                'password'   => $_POST['password'],
                'rol'        => $_POST['rol']
            ]);
        }

        header("Location: " . BASE_URL . "index.php?controller=adminUsuario&action=index");
        exit;
    }

    public function eliminar()
    {
        if (!isset($_GET['id'])) return;

        $usuarioModel = new Usuario();
        $usuarioModel->eliminar((int)$_GET['id']);

        header("Location: " . BASE_URL . "index.php?controller=adminUsuario&action=index");
        exit;
    }
}
