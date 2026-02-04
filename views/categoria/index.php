<section class="container py-5">

    <h2 class="text-center fw-bold mb-5">
        Categorías
    </h2>

    <div class="row g-4 justify-content-center">

        <?php foreach ($categorias as $c): ?>
            <div class="col-12 col-md-6 col-lg-4">

                <a href="<?= BASE_URL ?>index.php?controller=producto&action=verCategoria&id=<?= (int)$c['id'] ?>"
                   class="categoria-card text-decoration-none">

                    <div class="card categoria-box text-center h-100">

                        <div class="card-body d-flex align-items-center justify-content-center">
                            <h3 class="categoria-title">
                                <?= htmlspecialchars($c['nombre']) ?>
                            </h3>
                        </div>

                    </div>

                </a>

            </div>
        <?php endforeach; ?>

    </div>

</section>
