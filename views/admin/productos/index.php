<section class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            Productos de <?= htmlspecialchars($categoria['nombre']) ?>
        </h2>

        <a href="<?= BASE_URL ?>index.php?controller=adminProducto&action=crear&categoria_id=<?= $categoria['id'] ?>"
           class="btn btn-warning">
            + Nuevo producto
        </a>
    </div>

    <table class="table table-hover align-middle">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th class="text-end">Acciones</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['nombre']) ?></td>
                <td><?= number_format($p['precio'], 2) ?> €</td>
                <td><?= $p['stock'] ?></td>
                <td class="text-end">
                    <a href="<?= BASE_URL ?>index.php?controller=adminProducto&action=editar&id=<?= $p['id'] ?>"
                       class="btn btn-sm btn-outline-dark">
                        Editar
                    </a>

                    <a href="<?= BASE_URL ?>index.php?controller=adminProducto&action=eliminar&id=<?= $p['id'] ?>&categoria_id=<?= $categoria['id'] ?>"
                       class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('¿Eliminar este producto definitivamente?')">
                        Eliminar
                    </a>

                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($totalPaginas > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">

                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link"
                           href="<?= BASE_URL ?>index.php?controller=adminProducto&action=index&categoria_id=<?= $categoria['id'] ?>&page=<?= $i ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>

            </ul>
        </nav>
    <?php endif; ?>



    <a href="<?= BASE_URL ?>index.php?controller=adminCategoria&action=index"
       class="btn btn-link mt-3">
        ← Volver a categorías
    </a>

</section>
