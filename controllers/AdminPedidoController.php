<?php
require_once __DIR__ . '/../models/Pedido.php';

class AdminPedidoController
{
    // LISTADO DE PEDIDOS (ADMIN + PAGINACIÓN)
    public function index()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        $pedidoModel = new Pedido();

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $porPagina = 6;
        $offset = ($page - 1) * $porPagina;

        $pedidos = $pedidoModel->getAllPaginado($porPagina, $offset);
        $totalPedidos = $pedidoModel->countAll();
        $totalPaginas = ceil($totalPedidos / $porPagina);

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/admin/pedidos/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // CAMBIAR ESTADO DEL PEDIDO
    public function cambiarEstado()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if ($_POST) {
            $pedido_id = (int)$_POST['pedido_id'];
            $estado = $_POST['estado'];

            $pedidoModel = new Pedido();
            $pedidoModel->actualizarEstado($pedido_id, $estado);
        }

        header("Location: " . BASE_URL . "index.php?controller=adminPedido&action=index");
        exit;
    }
}
