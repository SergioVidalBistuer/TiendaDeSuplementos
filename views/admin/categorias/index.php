<section class="container py-5">

    <!-- CABECERA + BOTÓN NUEVA CATEGORÍA -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Gestión de categorías</h2>

        <a href="<?= BASE_URL ?>index.php?controller=adminCategoria&action=crear"
           class="btn btn-warning">
            + Nueva categoría
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($categorias as $c): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">

                        <h5 class="fw-bold">
                            <?= htmlspecialchars($c['nombre']) ?>
                        </h5>

                        <a href="<?= BASE_URL ?>index.php?controller=adminProducto&action=index&categoria_id=<?= $c['id'] ?>"
                           class="btn btn-dark mt-3 w-100">
                            Ver productos
                        </a>

                        <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
                            <a href="<?= BASE_URL ?>index.php?controller=adminCategoria&action=eliminar&id=<?= $c['id'] ?>"
                               class="btn btn-outline-danger btn-sm mt-2 w-100"
                               onclick="return confirm('¿Eliminar esta categoría?')">
                                Eliminar categoría
                            </a>
                        <?php endif; ?>


                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</section>
