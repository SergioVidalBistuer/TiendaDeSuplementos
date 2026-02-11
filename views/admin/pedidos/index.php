<section class="container py-5">

    <h2 class="fw-bold mb-4">Gestión de pedidos</h2>

    <table class="table table-hover align-middle">
        <thead class="table-light">
        <tr>
            <th>Nº Pedido</th>
            <th>Usuario</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Guardar</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($pedidos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['usuario_nombre']) ?></td>
                <td><?= $p['fecha'] ?> <?= $p['hora'] ?></td>
                <td><?= number_format($p['coste'], 2) ?> €</td>

                <td>
                    <form method="POST"
                          action="<?= BASE_URL ?>index.php?controller=adminPedido&action=cambiarEstado"
                          class="d-flex gap-2">

                        <input type="hidden" name="pedido_id" value="<?= $p['id'] ?>">

                        <select name="estado" class="form-select form-select-sm">
                            <option value="pendiente" <?= $p['estado']=='pendiente'?'selected':'' ?>>
                                Pendiente
                            </option>
                            <option value="enviado" <?= $p['estado']=='enviado'?'selected':'' ?>>
                                Enviado
                            </option>
                            <option value="completado" <?= $p['estado']=='completado'?'selected':'' ?>>
                                Completado
                            </option>
                        </select>
                </td>

                <td>
                    <button class="btn btn-sm btn-warning">
                        Guardar
                    </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link"
                       href="<?= BASE_URL ?>index.php?controller=adminPedido&action=index&page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>


</section>
