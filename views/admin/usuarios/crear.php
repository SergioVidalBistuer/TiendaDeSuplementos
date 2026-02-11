<section class="container py-5" style="max-width:600px">

    <h2 class="fw-bold mb-4">Crear usuario</h2>

    <form method="POST"
          action="<?= BASE_URL ?>index.php?controller=adminUsuario&action=guardar">

        <input class="form-control mb-3" name="nombre" placeholder="Nombre" required>
        <input class="form-control mb-3" name="apellidos" placeholder="Apellidos" required>
        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Contraseña" required>

        <select class="form-select mb-4" name="rol">
            <option value="user">Usuario</option>
            <option value="admin">Administrador</option>
        </select>

        <button class="btn btn-warning w-100">
            Guardar usuario
        </button>
    </form>

</section>
