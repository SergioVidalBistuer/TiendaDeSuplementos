<section class="container py-5">

    <h2 class="mb-4 fw-bold">Panel de administración</h2>

    <div class="row g-4">

        <div class="col-md-6 col-lg-4">
            <a href="<?= BASE_URL ?>index.php?controller=admin&action=productos"
               class="card shadow-sm text-decoration-none text-dark">
                <div class="card-body text-center">
                    <h5 class="fw-bold">Gestión de productos</h5>
                    <p class="text-muted mb-0">Crear, editar y eliminar productos</p>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="<?= BASE_URL ?>index.php?controller=admin&action=pedidos"
               class="card shadow-sm text-decoration-none text-dark">
                <div class="card-body text-center">
                    <h5 class="fw-bold">Gestión de pedidos</h5>
                    <p class="text-muted mb-0">Ver y cambiar estados</p>
                </div>
            </a>
        </div>

    </div>

</section>

