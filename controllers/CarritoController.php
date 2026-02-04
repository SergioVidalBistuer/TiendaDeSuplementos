<?php

require_once __DIR__ . '/../models/Variante.php';


class CarritoController
{
    // Añadir productos al carrito
    public function add()
    {
        if ($_POST) {
            $variante_id = (int)$_POST['variante_id'];
            $unidades = isset($_POST['unidades']) ? (int)$_POST['unidades'] : 1;

            if ($unidades < 1) {
                $unidades = 1;
            }

            if (!isset($_SESSION['carrito'])) {
                $_SESSION['carrito'] = [];
            }

            if (isset($_SESSION['carrito'][$variante_id])) {
                $_SESSION['carrito'][$variante_id] += $unidades;
            } else {
                $_SESSION['carrito'][$variante_id] = $unidades;
            }
        }

        header("Location: " . BASE_URL . "index.php?controller=carrito&action=index");
        exit;
    }



    // Mostrar carrito
    public function index()
    {
        $items = [];

        if (!empty($_SESSION['carrito'])) {
            $varianteModel = new Variante();

            foreach ($_SESSION['carrito'] as $variante_id => $unidades) {
                $variante = $varianteModel->getById((int)$variante_id);
                if ($variante) {
                    $variante['unidades'] = (int)$unidades;
                    $items[] = $variante;
                }
            }
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/carrito/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }


    // Quitar productos del carrito
    public function remove()
    {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            if (isset($_SESSION['carrito'][$id])) {
                unset($_SESSION['carrito'][$id]);
            }
        }

        header("Location: " . BASE_URL . "index.php?controller=carrito&action=index");
        exit;
    }


    // Vaciar carrito
    public function clear()
    {
        unset($_SESSION['carrito']);
        header("Location: " . BASE_URL . "index.php?controller=carrito&action=index");
        exit;
    }

}
