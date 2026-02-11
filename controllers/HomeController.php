<?php

require_once __DIR__ . '/../models/Producto.php';

class HomeController
{
    public function index()
    {
        $productoModel = new Producto();

        // Productos destacados mezclados
        $productosDestacados = $productoModel->getDestacadosMixtos(12);

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/home/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
