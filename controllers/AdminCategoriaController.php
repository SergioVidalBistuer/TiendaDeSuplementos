<?php

require_once __DIR__ . '/../models/Categoria.php';

class AdminCategoriaController
{
    // LISTADO
    public function index()
    {
        // Seguridad admin
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        $categoriaModel = new Categoria();
        $categorias = $categoriaModel->getAll();

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/admin/categorias/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // FORMULARIO CREAR
    public function crear()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/admin/categorias/crear.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // GUARDAR CATEGORÍA
    public function guardar()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if (!empty($_POST['nombre'])) {
            $categoriaModel = new Categoria();
            $categoriaModel->crear($_POST['nombre']);
        }

        header("Location: " . BASE_URL . "index.php?controller=adminCategoria&action=index");
        exit;
    }

    public function eliminar()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if (!isset($_GET['id'])) {
            header("Location: " . BASE_URL . "index.php?controller=adminCategoria&action=index");
            exit;
        }

        $id = (int)$_GET['id'];

        $categoriaModel = new Categoria();
        $categoriaModel->eliminar($id);

        header("Location: " . BASE_URL . "index.php?controller=adminCategoria&action=index");
        exit;
    }
}
