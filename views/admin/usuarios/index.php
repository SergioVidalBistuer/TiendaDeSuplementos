<section class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Gestión de usuarios</h2>


        <a href="<?= BASE_URL ?>index.php?controller=adminUsuario&action=crear"
           class="btn btn-warning">
            + Nuevo usuario
        </a>

    </div>

    <table class="table table-hover align-middle">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th class="text-end">Acciones</th>
        </tr>
        </thead>
        <tbody>

        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['rol'] ?></td>
                <td class="text-end">
                    <?php if ($u['rol'] !== 'admin'): ?>
                        <a href="<?= BASE_URL ?>index.php?controller=adminUsuario&action=eliminar&id=<?= $u['id'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('¿Eliminar usuario?')">
                            Eliminar
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

</section>
