<section class="container py-5">

    <h2 class="fw-bold mb-4">
        Resultados para:
        <span style="color: var(--gold-primary);">
            <?= htmlspecialchars($_GET['q']) ?>
        </span>
    </h2>

    <?php if (empty($productos)): ?>
        <p>No se encontraron productos.</p>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($productos as $p): ?>
                <div class="col-12 col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm border-0">

                        <div class="ratio ratio-1x1">
                            <img src="<?= BASE_URL ?>assets/img/productos/producto_<?= $p['id'] ?>.jpg"
                                 class="card-img-top object-fit-cover"
                                 onerror="this.src='<?= BASE_URL ?>assets/img/product-placeholder.png'">
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold"><?= htmlspecialchars($p['nombre']) ?></h5>

                            <p class="text-muted small mb-4">
                                <?= htmlspecialchars($p['descripcion']) ?>
                            </p>

                            <div class="mt-auto">
                                <a href="<?= BASE_URL ?>index.php?controller=producto&action=ver&id=<?= $p['id'] ?>"
                                   class="btn btn-dark w-100">
                                    Ver producto
                                </a>
                            </div>
                        </div>

                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>
