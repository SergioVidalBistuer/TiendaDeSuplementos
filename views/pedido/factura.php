<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
        .total { text-align: right; font-weight: bold; }
    </style>
</head>
<body>

<h1>Factura</h1>

<p><strong>Pedido nº:</strong> <?= $pedido['id'] ?></p>
<p><strong>Cliente:</strong> <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></p>
<p><strong>Dirección:</strong> <?= htmlspecialchars($pedido['direccion']) ?></p>
<p><strong>Fecha:</strong> <?= $pedido['fecha'] ?></p>

<table>
    <thead>
    <tr>
        <th>Producto</th>
        <th>Peso</th>
        <th>Precio</th>
        <th>Unidades</th>
        <th>Total</th>
    </tr>
    </thead>
    <tbody>
    <?php $total = 0; ?>
    <?php foreach ($lineas as $l): ?>
        <?php
        $subtotal = $l['precio'] * $l['unidades'];
        $total += $subtotal;
        ?>
        <tr>
            <td><?= htmlspecialchars($l['producto_nombre']) ?></td>
            <td><?= $l['peso_valor'] . $l['peso_unidad'] ?></td>
            <td><?= number_format($l['precio'], 2) ?> €</td>
            <td><?= $l['unidades'] ?></td>
            <td><?= number_format($subtotal, 2) ?> €</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<p class="total">TOTAL: <?= number_format($total, 2) ?> €</p>

</body>
</html>
