<section class="container py-5">

    <h2 class="fw-bold mb-4">Editar producto</h2>

    <form method="POST"
          action="<?= BASE_URL ?>index.php?controller=adminProducto&action=actualizar"
          enctype="multipart/form-data"
          class="card p-4 shadow-sm border-0">

        <input type="hidden" name="id" value="<?= $producto['id'] ?>">
        <input type="hidden" name="categoria_id" value="<?= $producto['categoria_id'] ?>">

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control"
                   value="<?= htmlspecialchars($producto['nombre']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"
                      rows="3"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio (€)</label>
            <input type="number" step="0.01" name="precio"
                   class="form-control" value="<?= $producto['precio'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock"
                   class="form-control" value="<?= $producto['stock'] ?>" required>
        </div>

        <!-- IMAGEN ACTUAL -->
        <div class="mb-3">
            <label class="form-label">Imagen actual</label><br>
            <img src="<?= BASE_URL ?>assets/img/productos/producto_<?= $producto['id'] ?>.jpg"
                 style="max-width:150px"
                 onerror="this.src='<?= BASE_URL ?>assets/img/product-placeholder.png'">
        </div>

        <!-- CAMBIAR IMAGEN -->
        <div class="mb-3">
            <label class="form-label">Cambiar imagen</label>
            <input type="file" name="imagen" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-warning w-100">
            Guardar cambios
        </button>

    </form>

    <a href="<?= BASE_URL ?>index.php?controller=adminProducto&action=index&categoria_id=<?= $producto['categoria_id'] ?>"
       class="btn btn-link mt-3">
        ← Volver a productos
    </a>

</section>
