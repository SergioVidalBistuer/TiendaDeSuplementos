<section class="container py-5">

    <h2 class="fw-bold mb-4">Tu carrito</h2>

    <?php if (empty($items)): ?>
        <div class="alert alert-info">
            Tu carrito está vacío.
        </div>

        <a href="<?= BASE_URL ?>index.php?controller=categoria&action=index"
           class="btn btn-warning">
            Seguir comprando
        </a>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table align-middle table-bordered bg-white">

                <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Formato</th>
                    <th>Precio</th>
                    <th>Unidades</th>
                    <th>Total</th>
                    <th></th>
                </tr>
                </thead>

                <tbody>

                <?php $totalCarrito = 0; ?>

                <?php foreach ($items as $item): ?>
                    <?php
                    $subtotal = $item['precio'] * $item['unidades'];
                    $totalCarrito += $subtotal;
                    ?>

                    <tr>

                        <!-- PRODUCTO -->
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img
                                        src="<?= BASE_URL ?>assets/img/productos/producto_<?= (int)$item['producto_id'] ?>.jpg"
                                        width="70"
                                        height="70"
                                        class="rounded object-fit-cover"
                                        onerror="this.src='<?= BASE_URL ?>assets/img/product-placeholder.png'">

                                <strong>
                                    <?= htmlspecialchars($item['producto_nombre']) ?>
                                </strong>
                            </div>
                        </td>

                        <!-- FORMATO -->
                        <td>
                            <?= $item['peso_valor'] . $item['peso_unidad'] ?>
                        </td>

                        <!-- PRECIO -->
                        <td>
                            <?= number_format($item['precio'], 2) ?> €
                        </td>

                        <!-- UNIDADES -->
                        <td>
                            <?= (int)$item['unidades'] ?>
                        </td>

                        <!-- TOTAL -->
                        <td class="fw-bold">
                            <?= number_format($subtotal, 2) ?> €
                        </td>

                        <!-- ELIMINAR -->
                        <td>
                            <a href="<?= BASE_URL ?>index.php?controller=carrito&action=remove&id=<?= (int)$item['id'] ?>"
                               class="btn btn-sm btn-outline-danger">
                                ✕
                            </a>
                        </td>

                    </tr>
                <?php endforeach; ?>

                </tbody>

            </table>
        </div>

        <!-- RESUMEN -->
        <div class="d-flex justify-content-between align-items-center mt-4">

            <h4>
                Total:
                <span class="text-warning fw-bold">
                    <?= number_format($totalCarrito, 2) ?> €
                </span>
            </h4>

            <div class="d-flex gap-2">
                <a href="<?= BASE_URL ?>index.php?controller=carrito&action=clear"
                   class="btn btn-outline-dark">
                    Vaciar carrito
                </a>

                <a href="<?= BASE_URL ?>index.php?controller=pedido&action=index"
                   class="btn btn-warning btn-lg w-200">
                    Finalizar Pedido
                </a>


            </div>

        </div>

    <?php endif; ?>

</section>
