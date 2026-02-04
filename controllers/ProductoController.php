<?php

require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Categoria.php';
require_once __DIR__ . '/../models/Variante.php';


class ProductoController
{
    public function verCategoria()
    {
        if (!isset($_GET['id'])) {
            die("Falta el id de categoría");
        }

        $categoria_id = (int)$_GET['id'];

        $productoModel = new Producto();

        // Zebra Pagination
        $pagination = new Zebra_Pagination();
        $pagination->records($productoModel->countByCategoria($categoria_id));
        $pagination->records_per_page(6);

        $page = $pagination->get_page();
        $offset = ($page - 1) * 6;

        $productos = $productoModel->getByCategoriaLimit($categoria_id, 8, $offset);

        // Nombre categoría
        $categoriaModel = new Categoria();
        $categorias = $categoriaModel->getAll();
        $nombreCategoria = "Categoría";

        foreach ($categorias as $c) {
            if ((int)$c['id'] === $categoria_id) {
                $nombreCategoria = $c['nombre'];
                break;
            }
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/producto/ver_categoria.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

   // Mostrar producto
    public function ver()
    {
        if (!isset($_GET['id'])) {
            die("Falta el id del productos");
        }

        $id = (int)$_GET['id'];

        $productoModel = new Producto();
        $producto = $productoModel->getById($id);

        if (!$producto) {
            die("Producto no encontrado");
        }

        // Variantes (pesos)
        $varianteModel = new Variante();
        $variantes = $varianteModel->getByProducto($producto['id']);

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/producto/ver.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }


    // Buscador
    public function buscar()
    {
        if (!isset($_GET['q']) || trim($_GET['q']) === '') {
            header("Location: " . BASE_URL);
            exit;
        }

        $q = trim($_GET['q']);

        $productoModel = new Producto();
        $productos = $productoModel->buscar($q);

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/producto/buscar.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

}
