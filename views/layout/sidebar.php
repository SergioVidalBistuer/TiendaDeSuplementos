<aside class="sidebar">
    <h3>Categorías</h3>
    <ul>
        <?php foreach ($categoriasSidebar as $cat): ?>
            <li style="margin:8px 0;">
                <a href="<?= BASE_URL ?>index.php?controller=producto&action=verCategoria&id=<?= $cat['id'] ?>">
                    <?= htmlspecialchars($cat['nombre']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</aside>
