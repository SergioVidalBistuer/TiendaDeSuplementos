<section class="container mt-5">

    <h2 class="mb-4">Datos de envío</h2>

    <form method="POST"
          action="<?= BASE_URL ?>index.php?controller=pedido&action=save">

        <div class="mb-3">
            <label class="form-label">Provincia</label>
            <input type="text" name="provincia" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Localidad</label>
            <input type="text" name="localidad" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" required>
        </div>

        <h4 class="mt-4">Método de pago</h4>

        <div class="form-check">
            <input class="form-check-input" type="radio" name="metodo_pago" value="visa">
            <label class="form-check-label">Tarjeta (VISA)</label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="radio" name="metodo_pago" value="visa">
            <label class="form-check-label">PayPal</label>
        </div>

        <button type="submit" class="btn btn-warning btn-lg mt-4 w-100">
            Confirmar pedido
        </button>

    </form>

</section>
