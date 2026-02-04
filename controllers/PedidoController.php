<?php

require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Variante.php';

class PedidoController
{
    // Formulario de pedido
    public function index()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . BASE_URL . "index.php?controller=usuario&action=login");
            exit;
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/pedido/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // Guardar pedido
    public function save()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: " . BASE_URL . "index.php?controller=usuario&action=login");
            exit;
        }

        if (empty($_SESSION['carrito'])) {
            header("Location: " . BASE_URL . "index.php?controller=carrito&action=index");
            exit;
        }

        // Validar campos
        $provincia   = trim($_POST['provincia'] ?? '');
        $localidad   = trim($_POST['localidad'] ?? '');
        $direccion   = trim($_POST['direccion'] ?? '');
        $metodoPago  = $_POST['metodo_pago'] ?? '';

        if ($provincia === '' || $localidad === '' || $direccion === '' || $metodoPago === '') {
            die("Todos los campos son obligatorios");
        }

        // Calcular total
        $varianteModel = new Variante();
        $coste = 0;

        foreach ($_SESSION['carrito'] as $variante_id => $unidades) {
            $variante = $varianteModel->getById($variante_id);
            $coste += $variante['precio'] * $unidades;
        }

        // Guardar pedido
        $pedidoModel = new Pedido();
        $pedido_id = $pedidoModel->save([
            'usuario_id'  => $_SESSION['usuario']['id'],
            'provincia'   => $provincia,
            'localidad'   => $localidad,
            'direccion'   => $direccion,
            'coste'       => $coste,
            'estado'      => 'confirmado',
            'metodo_pago' => $metodoPago
        ]);

        // Guardar líneas
        foreach ($_SESSION['carrito'] as $variante_id => $unidades) {
            $pedidoModel->saveLinea([
                'pedido_id'   => $pedido_id,
                'variante_id' => $variante_id,
                'unidades'    => $unidades
            ]);
        }

        unset($_SESSION['carrito']);

        header("Location: " . BASE_URL . "index.php?controller=pedido&action=confirmado&id=$pedido_id");
        exit;
    }


    // Pedido confirmado
    public function confirmado()
    {
        if (!isset($_SESSION['usuario']) || !isset($_GET['id'])) {
            die("Pedido no encontrado");
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/pedido/confirmado.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // Factura PDF
    public function factura()
    {
        if (!isset($_SESSION['usuario']) || !isset($_GET['id'])) {
            die("Pedido no encontrado");
        }

        $pedido_id = (int)$_GET['id'];

        $pedidoModel = new Pedido();
        $pedido = $pedidoModel->getById($pedido_id);
        $lineas = $pedidoModel->getLineas($pedido_id);

        if (!$pedido || empty($lineas)) {
            die("Datos del pedido no disponibles");
        }

        ob_start();
        require __DIR__ . '/../views/pedido/factura.php';
        $html = ob_get_clean();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();
        $dompdf->stream("factura_pedido_$pedido_id.pdf", ["Attachment" => true]);
    }
}
