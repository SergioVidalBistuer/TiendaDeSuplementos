<section class="container py-5" style="max-width:500px">

    <h2 class="fw-bold mb-4">Crear categoría</h2>

    <form method="POST"
          action="<?= BASE_URL ?>index.php?controller=adminCategoria&action=guardar">

        <div class="mb-3">
            <label class="form-label">Nombre de la categoría</label>
            <input type="text"
                   name="nombre"
                   class="form-control"
                   required>
        </div>

        <button class="btn btn-warning w-100">
            Guardar categoría
        </button>

    </form>

</section>
