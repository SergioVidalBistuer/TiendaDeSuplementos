<?php

require_once __DIR__ . '/../models/Categoria.php';

class CategoriaController
{
    public function index()
    {
        $categoria = new Categoria();
        $categorias = $categoria->getAll();

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/categoria/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
