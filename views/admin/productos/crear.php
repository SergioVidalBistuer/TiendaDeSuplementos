<form method="POST"
      action="<?= BASE_URL ?>index.php?controller=adminProducto&action=guardar"
      enctype="multipart/form-data"
      class="card p-4 shadow-sm border-0">

    <input type="hidden" name="categoria_id" value="<?= (int)$_GET['categoria_id'] ?>">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio (€)</label>
        <input type="number" step="0.01" name="precio" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Imagen del producto</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-warning w-100">
        Guardar producto
    </button>
</form>
