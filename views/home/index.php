<!-- HERO -->
<section class="container py-5 text-center">

    <h1 class="home-title mb-3">
        Bienvenido a <span style="color: var(--gold-primary);">KARMA FIT</span>
    </h1>

    <p class="home-subtitle mb-4">
        Suplementos deportivos de calidad premium para llevar tu entrenamiento al siguiente nivel.
    </p>

    <div class="d-flex justify-content-center gap-3">
        <a href="<?= BASE_URL ?>index.php?controller=categoria&action=index"
           class="btn btn-warning btn-lg">
            Ver categorías
        </a>

        <a href="<?= BASE_URL ?>index.php?controller=carrito&action=index"
           class="btn btn-outline-dark btn-lg">
            Ir al carrito
        </a>
    </div>

</section>

<!-- PRODUCTOS DESTACADOS (CARRUSEL MANUAL) -->
<section class="container py-5">

    <h2 class="text-center mb-4 fw-bold">
        Productos destacados
    </h2>

    <div id="productosCarousel" class="carousel slide">
        <div class="carousel-inner">

            <?php
            $chunks = array_chunk($productosDestacados, 3);
            foreach ($chunks as $index => $grupo):
                ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <div class="row g-4 justify-content-center">

                        <?php foreach ($grupo as $p): ?>
                            <div class="col-12 col-md-4">

                                <div class="card h-100 shadow-sm border-0 position-relative">

                                    <span class="badge badge-karma">TOP</span>

                                    <div class="ratio ratio-1x1">
                                        <img
                                                src="<?= BASE_URL ?>assets/img/productos/producto_<?= (int)$p['id'] ?>.jpg"
                                                class="card-img-top"
                                                alt="<?= htmlspecialchars($p['nombre']) ?>"
                                                onerror="this.src='<?= BASE_URL ?>assets/img/product-placeholder.png'">
                                    </div>

                                    <div class="card-body d-flex flex-column">

                                        <h5 class="card-title fw-bold">
                                            <?= htmlspecialchars($p['nombre']) ?>
                                        </h5>

                                        <p class="card-text text-muted small mb-4">
                                            <?= htmlspecialchars($p['descripcion']) ?>
                                        </p>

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
                </div>
            <?php endforeach; ?>

        </div>

        <!-- CONTROLES MANUALES -->
        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#productosCarousel"
                data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next"
                type="button"
                data-bs-target="#productosCarousel"
                data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

</section>

<!-- VENTAJAS -->
<section class="container py-5">

    <div class="row text-center g-4">

        <div class="col-md-4">
            <h5 class="fw-bold">Envío rápido</h5>
            <p class="text-muted">Recibe tu pedido en 24/48h</p>
        </div>

        <div class="col-md-4">
            <h5 class="fw-bold">Calidad premium</h5>
            <p class="text-muted">Trabajamos con las mejores marcas</p>
        </div>

        <div class="col-md-4">
            <h5 class="fw-bold">Pago seguro</h5>
            <p class="text-muted">Transacciones protegidas</p>
        </div>

    </div>

</section>
