<?php
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Categoria.php';

class AdminProductoController
{
    public function index()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if (!isset($_GET['categoria_id'])) {
            header("Location: " . BASE_URL . "index.php?controller=adminCategoria&action=index");
            exit;
        }

        $categoria_id = (int)$_GET['categoria_id'];

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $porPagina = 6;
        $offset = ($page - 1) * $porPagina;

        $productoModel = new Producto();
        $productos = $productoModel->getByCategoriaPaginado($categoria_id, $porPagina, $offset);

        $totalProductos = $productoModel->countByCategoria($categoria_id);
        $totalPaginas = ceil($totalProductos / $porPagina);

        $categoriaModel = new Categoria();
        $categoria = $categoriaModel->getById($categoria_id);

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/admin/productos/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    public function crear()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if (!isset($_GET['categoria_id'])) {
            header("Location: " . BASE_URL . "index.php?controller=adminCategoria&action=index");
            exit;
        }

        $categoria_id = (int)$_GET['categoria_id'];

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/admin/productos/crear.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    public function guardar()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if ($_POST) {
            $productoModel = new Producto();

            // Crear producto
            $producto_id = $productoModel->crear([
                'categoria_id' => $_POST['categoria_id'],
                'nombre'       => $_POST['nombre'],
                'descripcion'  => $_POST['descripcion'],
                'precio'       => $_POST['precio'],
                'stock'        => $_POST['stock']
            ]);

            // Subir imagen si existe
            if (!empty($_FILES['imagen']['name'])) {
                $ruta = __DIR__ . '/../assets/img/productos/';
                if (!is_dir($ruta)) {
                    mkdir($ruta, 0777, true);
                }

                move_uploaded_file(
                    $_FILES['imagen']['tmp_name'],
                    $ruta . 'producto_' . $producto_id . '.jpg'
                );
            }
        }

        header(
            "Location: " . BASE_URL .
            "index.php?controller=adminProducto&action=index&categoria_id=" . $_POST['categoria_id']
        );
        exit;
    }
    public function editar()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if (!isset($_GET['id'])) {
            header("Location: " . BASE_URL);
            exit;
        }

        $productoModel = new Producto();
        $producto = $productoModel->getById((int)$_GET['id']);

        if (!$producto) {
            die("Producto no encontrado");
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/admin/productos/editar.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    public function actualizar()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if ($_POST) {
            $productoModel = new Producto();

            $productoModel->actualizar([
                'id'          => $_POST['id'],
                'nombre'      => $_POST['nombre'],
                'descripcion' => $_POST['descripcion'],
                'precio'      => $_POST['precio'],
                'stock'       => $_POST['stock']
            ]);

            // Cambiar imagen si se sube una nueva
            if (!empty($_FILES['imagen']['name'])) {
                $ruta = __DIR__ . '/../assets/img/productos/';
                move_uploaded_file(
                    $_FILES['imagen']['tmp_name'],
                    $ruta . 'producto_' . $_POST['id'] . '.jpg'
                );
            }

            header(
                "Location: " . BASE_URL .
                "index.php?controller=adminProducto&action=index&categoria_id=" . $_POST['categoria_id']
            );
            exit;
        }
    }



    public function eliminar()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: " . BASE_URL);
            exit;
        }

        if (!isset($_GET['id']) || !isset($_GET['categoria_id'])) {
            header("Location: " . BASE_URL);
            exit;
        }

        $id = (int)$_GET['id'];
        $categoria_id = (int)$_GET['categoria_id'];

        $productoModel = new Producto();
        $productoModel->eliminar($id);

        // Borrar imagen
        $rutaImagen = __DIR__ . '/../assets/img/productos/producto_' . $id . '.jpg';
        if (file_exists($rutaImagen)) {
            unlink($rutaImagen);
        }

        header(
            "Location: " . BASE_URL .
            "index.php?controller=adminProducto&action=index&categoria_id=" . $categoria_id
        );
        exit;
    }




}
