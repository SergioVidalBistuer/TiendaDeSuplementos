<?php

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Pedido.php';


class UsuarioController
{
    // Formulario de registro
    public function register()
    {
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/usuario/register.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // Guardar registro
    public function save()
    {
        if ($_POST) {
            $usuario = new Usuario();
            $usuario->register(
                $_POST['nombre'],
                $_POST['apellidos'],
                $_POST['email'],
                $_POST['password']
            );
        }

        header("Location: " . BASE_URL . "index.php?controller=usuario&action=login");
        exit;
    }

    // Formulario login
    public function login()
    {
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/usuario/login.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // Hacer login
    public function auth()
    {
        if ($_POST) {
            $usuarioModel = new Usuario();
            $usuario = $usuarioModel->login($_POST['email'], $_POST['password']);

            if ($usuario) {
                $_SESSION['usuario'] = $usuario;
                header("Location: " . BASE_URL);
                exit;
            } else {
                $_SESSION['login_error'] = 'Email o contraseña incorrectos';
                header("Location: " . BASE_URL . "index.php?controller=usuario&action=login");
                exit;
            }
        }
    }


    // Logout
    public function logout()
    {
        unset($_SESSION['usuario']);
        header("Location: " . BASE_URL);
        exit;
    }

    public function perfil()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . BASE_URL . "index.php?controller=usuario&action=login");
            exit;
        }

        $usuario = $_SESSION['usuario'];

        // Sección a mostrar (cuenta o pedidos)
        $tab = $_GET['tab'] ?? 'cuenta';

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $porPagina = 5;

        $pedidoModel = new Pedido();
        $pedidos = $pedidoModel->getByUsuarioPaginado($usuario['id'], $page, $porPagina);
        $totalPedidos = $pedidoModel->countByUsuario($usuario['id']);
        $totalPaginas = ceil($totalPedidos / $porPagina);


        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/usuario/perfil.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }


}
