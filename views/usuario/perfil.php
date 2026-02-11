<div class="container mt-4">



    <?php if ($tab === 'cuenta'): ?>
        <h4> Mi cuenta </h4>
        <div class="card">
            <div class="card-body">
                <p><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($tab === 'pedidos'): ?>
        <h4>Mis pedidos</h4>

        <?php if (empty($pedidos)): ?>
            <p>No has realizado pedidos todavía.</p>
        <?php else: ?>
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Nº Pedido</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Factura</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($pedidos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= $p['fecha'] ?> <?= $p['hora'] ?></td>
                        <td><?= number_format($p['coste'], 2) ?> €</td>
                        <td><?= htmlspecialchars($p['estado']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>index.php?controller=pedido&action=factura&id=<?= $p['id'] ?>">
                                PDF
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if ($totalPaginas > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">

                        <!-- PAGINACIÓN En Mis Pedidos -->

                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link"
                                   href="<?= BASE_URL ?>index.php?controller=usuario&action=perfil&tab=pedidos&page=<?= $i ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                    </ul>
                </nav>
            <?php endif; ?>

        <?php endif; ?>
    <?php endif; ?>

</div>
