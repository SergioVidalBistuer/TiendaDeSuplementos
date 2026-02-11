<section class="container mt-5">

    <div class="row g-5">

        <!-- IMAGEN PRODUCTO -->
        <div class="col-12 col-md-6">
            <div class="card shadow-sm border-0 position-relative">

                <!-- BADGE -->
                <span class="badge badge-karma">TOP</span>

                <div class="ratio ratio-1x1">
                    <img
                            src="<?= BASE_URL ?>assets/img/productos/producto_<?= (int)$producto['id'] ?>.jpg"
                            class="img-fluid object-fit-cover rounded"
                            alt="<?= htmlspecialchars($producto['nombre']) ?>"
                            onerror="this.src='<?= BASE_URL ?>assets/img/product-placeholder.png'">
                </div>
            </div>
        </div>

        <!-- INFO PRODUCTO -->
        <div class="col-12 col-md-6">

            <h1 class="fw-bold mb-3">
                <?= htmlspecialchars($producto['nombre']) ?>
            </h1>

            <p class="text-muted mb-4">
                <?= htmlspecialchars($producto['descripcion']) ?>
            </p>

            <!-- PRECIO DESTACADO -->
            <?php if (!empty($variantes)): ?>
                <p class="product-price mb-3">
                    Desde <strong><?= number_format((float)$variantes[0]['precio'], 2) ?> €</strong>
                </p>
            <?php endif; ?>

            <!-- FORMATO / PESO -->
            <?php if (!empty($variantes)): ?>
                <form method="POST"
                      action="<?= BASE_URL ?>index.php?controller=carrito&action=add"
                      class="mb-4">

                    <!-- FORMATO -->
                    <label class="form-label fw-semibold">
                        Elige formato:
                    </label>

                    <select name="variante_id"
                            class="form-select mb-3"
                            required>
                        <?php foreach ($variantes as $v): ?>
                            <option value="<?= (int)$v['id'] ?>">
                                <?= $v['peso_valor'] . $v['peso_unidad'] ?>
                                — <?= number_format((float)$v['precio'], 2) ?> €
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <!-- CANTIDAD -->
                    <label class="form-label fw-semibold">
                        Cantidad:
                    </label>

                    <input type="number"
                           name="unidades"
                           class="form-control mb-3"
                           value="1"
                           min="1"
                           max="10"
                           required>

                    <!-- BOTÓN -->
                    <button type="submit"
                            class="btn btn-warning btn-lg w-100">
                        Añadir al carrito
                    </button>

                </form>

            <?php else: ?>
                <p class="text-danger fw-bold">
                    No hay formatos disponibles.
                </p>
            <?php endif; ?>

            <!-- VOLVER -->
            <a href="<?= BASE_URL ?>index.php?controller=producto&action=verCategoria&id=<?= (int)$producto['categoria_id'] ?>"
               class="text-decoration-none text-muted">
                ← Volver a la categoría
            </a>

        </div>

    </div>

</section>
