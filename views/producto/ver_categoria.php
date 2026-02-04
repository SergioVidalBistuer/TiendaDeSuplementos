<section class="content">

    <h2 class="categoria-heading text-center mb-5 mt-4">
        Productos de: <?= htmlspecialchars($nombreCategoria) ?>
    </h2>

    <?php if (empty($productos)): ?>
        <p>No hay productos en esta categoría todavía.</p>
    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($productos as $p): ?>
                <div class="col-12 col-md-6 col-lg-3">

                <div class="card h-100 shadow-sm border-0 position-relative">

                        <!-- BADGE (PASO 5) -->
                        <span class="badge badge-karma">TOP</span>

                        <!-- IMAGEN -->
                        <div class="ratio ratio-1x1">
                            <img
                                    src="<?= BASE_URL ?>assets/img/productos/producto_<?= (int)$p['id'] ?>.jpg"
                                    class="card-img-top"
                                    alt="<?= htmlspecialchars($p['nombre']) ?>"
                                    onerror="this.src='<?= BASE_URL ?>assets/img/product-placeholder.png'">
                        </div>

                        <!-- CUERPO -->
                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title fw-bold">
                                <?= htmlspecialchars($p['nombre']) ?>
                            </h5>

                            <p class="card-text text-muted small mb-4">
                                <?= htmlspecialchars($p['descripcion']) ?>
                            </p>

                            <!-- BOTÓN SIEMPRE ABAJO -->
                            <div class="mt-auto">
                                <a href="<?= BASE_URL ?>index.php?controller=producto&action=ver&id=<?= (int)$p['id'] ?>"
                                   class="btn btn-dark w-100">
                                    Ver producto
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>

        <!-- PAGINACIÓN -->
        <div class="d-flex justify-content-center mt-4">
            <?php $pagination->render(); ?>
        </div>

    <?php endif; ?>

</section>
